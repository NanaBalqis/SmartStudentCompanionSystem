# Smart Student Companion System

This research project combines a PHP web application with a Python deep neural network (DNN) for student stress-level prediction.

| Folder | Contents |
| --- | --- |
| `SmartStudentCompanionSystem/` | CodeIgniter 4 application |
| `SmartStudentCompanionSystem_Python/` | Python training and prediction scripts, trained model files, and experiment results |

The PHP app needs its Composer dependencies (`composer install` in the app folder) and a local `.env`. `app/Controllers/StressController.php` references the Python component using a `C:/laragon/www/` path. Adjust that reference if your checkout is in a different location.

The research CSVs are kept outside version control. To rerun preprocessing or training, place an authorized dataset in `SmartStudentCompanionSystem_Python/data/` using the filenames expected by the Python scripts.
