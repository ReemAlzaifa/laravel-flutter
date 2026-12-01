# Products App (Flutter + Laravel)

- `laravel_api`: Laravel API with two endpoints: `GET /api/products` and `GET /api/products/{id}`.
- `flutter_app`: Flutter app with a products list page and a product details page, using the `http` package.

## Run the API

```bash
cd laravel_api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## Run the app

```bash
cd flutter_app
flutter create . --project-name products_app
flutter pub get
flutter run
```

`flutter create .` generates the platform folders (android, ios, web, windows...) and keeps the existing `lib` and `pubspec.yaml`. After running it, delete `test/widget_test.dart` (it tests the default counter app), and for Android open `android/app/src/main/AndroidManifest.xml`:
- add `<uses-permission android:name="android.permission.INTERNET"/>` before `<application`
- add `android:usesCleartextTraffic="true"` to the `<application` tag (the API uses `http`, not `https`)

Base URL is in `lib/services/api_service.dart`:
- Android emulator: `http://10.0.2.2:8000/api`
- Chrome / Windows: `http://127.0.0.1:8000/api`
- Real phone: run `php artisan serve --host=0.0.0.0` and use your PC's IP.
