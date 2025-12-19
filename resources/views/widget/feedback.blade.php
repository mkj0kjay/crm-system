<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Обратная связь</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="widget-container">
        <div id="form-container">
            <h2 class="mb-4">Напишите нам</h2>
            <form id="feedback-form" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Имя *</label>
                        <input type="text" id="name" name="name" class="form-control" required>
                        <div class="field-error hidden" data-field="name"></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                        <div class="field-error hidden" data-field="email"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="phone" class="form-label">Телефон</label>
                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="+7 999 123 45 67">
                    <div class="field-error hidden" data-field="phone"></div>
                </div>
                <div class="mb-3">
                    <label for="subject" class="form-label">Тема *</label>
                    <input type="text" id="subject" name="subject" class="form-control" required>
                    <div class="field-error hidden" data-field="subject"></div>
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Сообщение *</label>
                    <textarea id="message" name="message" class="form-control" rows="4" required></textarea>
                    <div class="field-error hidden" data-field="message"></div>
                </div>
                <div class="mb-3">
                    <label for="attachments" class="form-label">Вложения (необязательно)</label>
                    <input type="file" id="attachments" name="attachments[]" class="form-control" multiple>
                    <div class="field-error hidden" data-field="attachments"></div>
                </div>
                <button type="submit" class="btn btn-primary" id="submit-btn">Отправить</button>
            </form>
        </div>

        <div id="success-container" class="hidden">
            <div class="alert alert-success">
                <h5>Спасибо!</h5>
                <p class="mb-0">Ваше сообщение успешно отправлено. Мы свяжемся с вами в ближайшее время.</p>
            </div>
            <button type="button" class="btn btn-primary" onclick="resetForm()">Отправить ещё</button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
