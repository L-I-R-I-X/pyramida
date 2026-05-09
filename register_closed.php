<?php

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Подать заявку — Конкурс «Пирамида»</title>
    <meta name="description" content="Регистрация участника конкурса архитектурной графики">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main>
        <section class="page-header">
            <div class="container">
                <h1>Подать заявку</h1>
                <p>Заполните форму для участия в конкурсе</p>
            </div>
        </section>
        
        <section class="section register-section">
            <div class="container">
                <div class="register-wrapper">
                    <div class="register-info">
                        <h2>📋 Информация об участии</h2>
                        
                        <ul class="requirements-list">
                            <li><strong>Участники:</strong> студенты архитектурных и художественных учебных заведений</li>
                            <li><strong>Взнос:</strong> участие бесплатное</li>
                            <li><strong>Формат:</strong> JPG, JPEG (от 150 до 300 dpi)</li>
                            <li><strong>Размер:</strong> от 1 Мб до 10 Мб</li>
                            <li><strong>Срок подачи:</strong> до 10 мая 2026</li>
                        </ul>
                        
                        <div class="info-block">
                            <h3>📧 Контакты для вопросов</h3>
                            <p><strong>Контактное лицо:</strong> Минеева Зоя Владимировна, Шипилина Евгения Владимировна</p>
                            <p><strong>E-mail контактного лица Конкурса:</strong> <a href="mailto:Shipillina@list.ru">Shipillina@list.ru</a></p>
                            <p><strong>Телефон контактного лица Конкурса:</strong></p>
                            <p>+7 (913) 623-48-34 — Евгения Владимировна</p>
                            <p>+7 (913) 629-32-68 — Зоя Владимировна</p>
                        </div>
                        
                        <div class="info-block">
                            <h3>⚠️ Важно</h3>
                            <p>После подведения итогов дипломы и сертификаты участников будут доступны для скачивания на сайте во вкладках «Победители» и Участники»</p>
                        </div>
                    </div>
                    
                    <div class="register-form-container">
                        <div class="alert alert-closed">
                            <h3>🔒 Прием заявок завершен</h3>
                            <p>К сожалению, регистрация участников конкурса завершена.</p>
                            <p>Информация о победителях будет опубликована на сайте после подведения итогов жюри.</p>
                        </div>
                        
                        <div class="form-actions">
                            <a href="index.php" class="btn btn-outline btn-large">На главную</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    
    <?php include 'includes/footer.php'; ?>
    
    <script src="assets/js/script.js"></script>
</body>
</html>
