# Smart Student Companion System

Smart Student Companion System is a research prototype that estimates a student's stress level from daily activity and GPA. A CodeIgniter web application collects check-ins and tracks results over time. A Python deep neural network (DNN) classifies each check-in as **Low**, **Moderate**, or **High**.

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

The saved [split experiment](SmartStudentCompanionSystem_Python/models/manual_dnn_split_results.csv) reports **97.5% accuracy** on a 90:10 split and **96.0%** on an 80:20 split. The [upgraded tuning run](SmartStudentCompanionSystem_Python/models/manual_dnn_upgraded_tuning_results.csv) reports **99.25% test accuracy** for its best recorded learning rate. These are exploratory results on the project dataset. The preprocessing script fits the scaler before the split, and the upgraded script selects the best run by test accuracy. For an independent estimate, fit preprocessing on training data only, tune on validation data, and reserve a final test set for one evaluation.

The raw and processed student datasets, environment files, and database records stay local. This prototype is intended for research and educational use.
