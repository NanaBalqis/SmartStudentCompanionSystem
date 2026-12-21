# Smart Student Companion System

Smart Student Companion System is a web-based research prototype for student well-being, based on the paper *DNN-Based Student Stress Detection with LLM-Assisted Personalized Recommendations*. Students enter six academic and lifestyle measures in a CodeIgniter web app. A Python deep neural network (DNN) classifies the check-in as **Low**, **Moderate**, or **High** stress. When enabled, the Gemini API uses the predicted category and check-in context to generate personalized wellness suggestions.

The project pairs an estimated stress category with practical guidance on study habits, time management, sleep, and physical activity. Students can track check-ins over time and use the app’s advisor, study-plan generator, and support resources.

## Features

- Student registration and sign-in.
- One stress check-in per student per day, with a predicted level, model score, and lifestyle insights.
- Progress tracking and printable analysis history.
- Wellness tips and student support resources.
- Optional Gemini-powered advisor and study-plan generation, plus admin-triggered email reminders.

## How it works

```text
Student check-in → CodeIgniter controller → Python prediction script
                                              ↓
                                  Scale inputs → Run NumPy DNN
                                              ↓
Analysis page ← CodeIgniter ← JSON prediction and class probabilities
                     ↓
            MySQL stress history
```

The PHP app launches the Python script as a local process. Python takes six numeric arguments in this order: daily study, extracurricular, sleep, social, and physical activity hours, followed by GPA. The model uses a saved MinMax scaler, two ReLU hidden layers, and a softmax output. The JSON response includes the class ID, label, score, and probabilities in Low, Moderate, High order. Gemini supports the advisor and study plan independently of DNN inference.

### Research model

The study used the [Student Lifestyle Dataset on Kaggle](https://www.kaggle.com/datasets/steve1215rogg/student-lifestyle-dataset). The six inputs are daily study hours, extracurricular activity hours, sleep hours, social hours, physical activity hours, and GPA. Preprocessing drops student IDs, removes incomplete and duplicate rows, encodes the three labels, and applies MinMax scaling.

The final NumPy DNN has two fully connected hidden layers with **128 and 64 neurons**, ReLU activations, and a three-class softmax output. The training script uses He initialization, 30% dropout, balanced class weights with weighted cross-entropy, Adam, gradient clipping, and early stopping. The best recorded learning rate was **0.01**.

## Repository layout

| Path | Purpose |
| --- | --- |
| [`SmartStudentCompanionSystem/`](SmartStudentCompanionSystem/) | CodeIgniter 4 app, views, controllers, tests, and public assets |
| [`SmartStudentCompanionSystem_Python/python_scripts/`](SmartStudentCompanionSystem_Python/python_scripts/) | Data preprocessing, inference, training, and evaluation |
| [`SmartStudentCompanionSystem_Python/models/`](SmartStudentCompanionSystem_Python/models/) | Trained weights and experiment results |
| [`predict_manual.py`](SmartStudentCompanionSystem_Python/python_scripts/predict_manual.py) | Entry point used by the web app. It loads `models/manual_dnn_model.npz` and the Python project’s root `scaler.pkl`. |

## Local development

You’ll need Git, PHP 8.2 or later with the required CodeIgniter extensions (including MySQLi for this configuration), Composer, MySQL, and Python 3. The commands below use Windows PowerShell and start from the parent directory where you want the checkout.

```powershell
git clone https://github.com/NanaBalqis/SmartStudentCompanionSystem.git
cd SmartStudentCompanionSystem

python -m venv .venv
.\.venv\Scripts\python.exe -m pip install numpy joblib scikit-learn
.\.venv\Scripts\python.exe .\SmartStudentCompanionSystem_Python\python_scripts\predict_manual.py 5.1 3.9 9.2 1.2 4.6 2.67

cd SmartStudentCompanionSystem
composer install
```

The Python command should print a JSON prediction. It uses the bundled weights and scaler, so inference can be checked without the training dataset. Use a scikit-learn version compatible with the bundled scaler. This repository currently has no pinned Python dependency file.

Create a local `.env` inside the PHP app directory. Replace these sample values with your own configuration.

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
database.default.hostname = localhost
database.default.database = student_companion
database.default.username = your_local_db_user
database.default.password = your_local_db_password
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Restore the project’s database schema before testing registration and check-ins. The app expects the [`users`](SmartStudentCompanionSystem/app/Models/UserModel.php) and [`stress_records`](SmartStudentCompanionSystem/app/Models/StressRecordModel.php) tables, including a `created_at` timestamp on each stress record that the database fills on insert. This repository contains neither a schema dump nor application-specific migrations.

In [`StressController.php`](SmartStudentCompanionSystem/app/Controllers/StressController.php), point `$python` at your virtual environment’s Python executable and `$script` at your checkout’s `predict_manual.py`. The checked-in script path points to the original Laragon installation. If the Python executable path contains spaces, wrap it with `escapeshellarg()` when building the command. For Laragon or another web server, set the PHP app’s document root to `public/`.

From the PHP app folder, start the development server and open `http://localhost:8080/`.

```powershell
php spark serve
```

Register a test user, sign in, submit a check-in under **My Analysis**, and confirm the result appears in **History**. Run `composer test` for the PHP test suite after configuring its test dependencies.

| Optional feature | Configuration |
| --- | --- |
| AI advisor and study plans | Set `GEMINI_API_KEY` in the local PHP environment. These features send prompts to Gemini. |
| Reminder emails | Configure the CodeIgniter mail transport and sender (`email.fromEmail`, `email.fromName`), then set `ADMIN_EMAIL` to the authorized account. |

## Model development and evaluation

For training, install `pandas` in the Python environment in addition to the inference dependencies. The separate `train_DNN.py` Keras experiment also requires TensorFlow. Place an authorized `student_lifestyle_dataset.csv` under `SmartStudentCompanionSystem_Python/data/`. The expected columns, in order, are:

```csv
Student_ID,Study_Hours_Per_Day,Extracurricular_Hours_Per_Day,Sleep_Hours_Per_Day,Social_Hours_Per_Day,Physical_Activity_Hours_Per_Day,GPA,Stress_Level
```

From the repository root, run the preprocessing and upgraded NumPy training scripts:

```powershell
.\.venv\Scripts\python.exe .\SmartStudentCompanionSystem_Python\python_scripts\preprocess.py
.\.venv\Scripts\python.exe .\SmartStudentCompanionSystem_Python\python_scripts\train_model_manual_upgrade.py
```

Preprocessing removes duplicate and incomplete rows, drops the student identifier, maps the target labels, and scales the six input features. Retraining can replace the bundled model weights, scaler, and experiment outputs. Run it in a separate checkout if you need to retain the original artifacts.

## Reported research results

The paper selected an **80:20 train/test split**, with a validation subset taken from the training portion. Table IV reports the following results for the tuned DNN. The earlier [split experiment](SmartStudentCompanionSystem_Python/models/manual_dnn_split_results.csv) reported 96.00% accuracy for the 80:20 split before the final tuning run.

| Metric | Reported result |
| --- | ---: |
| Test accuracy | 99.25% |
| Precision | 99.00% |
| Recall | 99.00% |
| F1-score | 99.00% |
| Test loss | 0.0322 |
| Correct predictions | 397 of 400 |

The [saved tuning results](SmartStudentCompanionSystem_Python/models/manual_dnn_upgraded_tuning_results.csv) also record the 99.25% result. These figures describe the project dataset and evaluation procedure. The preprocessing script fits the scaler before splitting, and the upgraded script selects its best run by test accuracy. A follow-up evaluation should fit preprocessing on training data only, tune on validation data, and keep a separate final test set.

### Gemini recommendation evaluation

The paper assessed generated guidance separately through qualitative expert review. It reports that reviewed responses reflected the predicted stress category and lifestyle inputs, gave clear and practical suggestions, and encouraged seeking support when appropriate. The criteria included relevance, personalization, clarity, supportiveness, and safety.

The raw and processed student datasets, environment files, and database records stay local. The prototype is intended for research and educational use. Its inputs are self-reported and its recommendation feature depends on an external API. The stress estimate is for wellness guidance and should not be used for diagnosis or treatment.
