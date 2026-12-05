<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5">Свяжитесь с нами</h2>
        
        <div class="row g-4">
            <!-- Левая колонка -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <h4 class="card-title">Наши контакты</h4>
                        <p class="text-muted mb-4">
                            Мы всегда рады новым проектам. Напишите нам или приезжайте в гости!
                        </p>
                        
                        <ul class="list-unstyled mb-4">
                            <li class="mb-3">
                                <strong class="d-block">📍 Адрес:</strong>
                                г. Краснодар, ул. Примерная, д. 10
                            </li>
                            <li class="mb-3">
                                <strong class="d-block">📞 Телефон:</strong>
                                <a href="tel:+79990000000" class="text-decoration-none text-dark">+7 (999) 000-00-00</a>
                            </li>
                            <li>
                                <strong class="d-block">✉️ Email:</strong>
                                <a href="mailto:info@mysite.ru" class="text-decoration-none text-dark">info@mysite.ru</a>
                            </li>
                        </ul>

                        <!-- форма обратной связи -->
                        <form action="/send-message" method="POST">
                            <div class="mb-3">
                                <label for="name" class="form-label">Ваше имя</label>
                                <input type="text" class="form-control" id="name" placeholder="Иван Иванов" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" placeholder="name@example.com" required>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Сообщение</label>
                                <textarea class="form-control" id="message" rows="3" placeholder="Расскажите о вашем проекте..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-dark w-100">Отправить</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Карта -->
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm overflow-hidden map-card">
                    <iframe 
                        src="https://yandex.ru/map-widget/v1/?ll=38.976%2C45.035&z=15&pt=38.976,45.035,pm2rdm" 
                        width="100%" 
                        height="100%" 
                        style="border: 0;" 
                        allowfullscreen="" 
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>
