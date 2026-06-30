<div class="container" style="padding: 40px 20px;">
    <div style="max-width: 1000px; margin: 0 auto;">
        <h1 style="color: #2d3748; margin-bottom: 10px;">📊 Формирование отчёта</h1>
        <p style="color: #7a8c9f; margin-bottom: 30px;">Выберите тип отчёта для формирования</p>

        <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 24px;">

            <!-- Полный отчёт -->
            <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 32px; border-radius: 16px; color: white; position: relative; overflow: hidden;">
                <div style="position: absolute; top: -20px; right: -20px; font-size: 120px; opacity: 0.1;">📋</div>
                <div style="position: relative; z-index: 1;">
                    <div style="font-size: 40px; margin-bottom: 12px;">📋</div>
                    <h3 style="margin: 0 0 8px 0; font-size: 20px;">Полный отчёт</h3>
                    <p style="opacity: 0.85; font-size: 14px; margin-bottom: 20px; line-height: 1.5;">
                        Сводная статистика, аспиранты, публикации, диссертации и научные руководители
                    </p>
                    <ul style="list-style: none; padding: 0; margin-bottom: 24px; font-size: 13px; opacity: 0.9;">
                        <li style="margin-bottom: 6px;">✅ Общая статистика</li>
                        <li style="margin-bottom: 6px;">✅ Список аспирантов</li>
                        <li style="margin-bottom: 6px;">✅ Все публикации</li>
                        <li style="margin-bottom: 6px;">✅ Диссертации и защиты</li>
                        <li>✅ Научные руководители</li>
                    </ul>
                    <a href="/up_1-master/public/reports/generate"
                       style="display: block; padding: 12px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 8px; text-align: center; font-weight: 600;">
                        Сформировать
                    </a>
                </div>
            </div>

            <!-- По аспирантам -->
            <div style="background: white; padding: 32px; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 2px solid #e8ecf1;">
                <div style="font-size: 40px; margin-bottom: 12px;">👥</div>
                <h3 style="margin: 0 0 8px 0; font-size: 20px; color: #2d3748;">По аспирантам</h3>
                <p style="color: #7a8c9f; font-size: 14px; margin-bottom: 20px; line-height: 1.5;">
                    Подробная информация об аспирантах, их руководителях и научной работе
                </p>
                <ul style="list-style: none; padding: 0; margin-bottom: 24px; font-size: 13px; color: #5a6c84;">
                    <li style="margin-bottom: 6px;">📌 ФИО и кафедра</li>
                    <li style="margin-bottom: 6px;">📌 Научный руководитель</li>
                    <li style="margin-bottom: 6px;">📌 Дата зачисления</li>
                    <li style="margin-bottom: 6px;">📌 Количество публикаций</li>
                    <li>📌 Статус диссертации</li>
                </ul>
                <a href="/up_1-master/public/reports/generate?type=students"
                   style="display: block; padding: 12px; background: #f8f9fc; color: #5a6c84; text-decoration: none; border-radius: 8px; text-align: center; font-weight: 600; border: 2px solid #e0e0e0;">
                    Сформировать
                </a>
            </div>

            <!-- По публикациям -->
            <div style="background: white; padding: 32px; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 2px solid #e8ecf1;">
                <div style="font-size: 40px; margin-bottom: 12px;">📄</div>
                <h3 style="margin: 0 0 8px 0; font-size: 20px; color: #2d3748;">По публикациям</h3>
                <p style="color: #7a8c9f; font-size: 14px; margin-bottom: 20px; line-height: 1.5;">
                    Все научные публикации с указанием изданий и авторов
                </p>
                <ul style="list-style: none; padding: 0; margin-bottom: 24px; font-size: 13px; color: #5a6c84;">
                    <li style="margin-bottom: 6px;">📌 Название публикации</li>
                    <li style="margin-bottom: 6px;">📌 Издание / журнал</li>
                    <li style="margin-bottom: 6px;">📌 Дата публикации</li>
                    <li style="margin-bottom: 6px;">📌 Автор (аспирант)</li>
                    <li>📌 Публикации за текущий год</li>
                </ul>
                <a href="/up_1-master/public/reports/generate?type=publications"
                   style="display: block; padding: 12px; background: #f8f9fc; color: #5a6c84; text-decoration: none; border-radius: 8px; text-align: center; font-weight: 600; border: 2px solid #e0e0e0;">
                    Сформировать
                </a>
            </div>

            <!-- По защитам -->
            <div style="background: white; padding: 32px; border-radius: 16px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); border: 2px solid #e8ecf1;">
                <div style="font-size: 40px; margin-bottom: 12px;">🎓</div>
                <h3 style="margin: 0 0 8px 0; font-size: 20px; color: #2d3748;">По защитам</h3>
                <p style="color: #7a8c9f; font-size: 14px; margin-bottom: 20px; line-height: 1.5;">
                    Диссертации, статус защиты и результаты
                </p>
                <ul style="list-style: none; padding: 0; margin-bottom: 24px; font-size: 13px; color: #5a6c84;">
                    <li style="margin-bottom: 6px;">📌 Тема диссертации</li>
                    <li style="margin-bottom: 6px;">📌 Автор (аспирант)</li>
                    <li style="margin-bottom: 6px;">📌 Дата защиты</li>
                    <li style="margin-bottom: 6px;">📌 Статус (защищена / в процессе)</li>
                    <li>📌 Статистика защит</li>
                </ul>
                <a href="/up_1-master/public/reports/generate?type=theses"
                   style="display: block; padding: 12px; background: #f8f9fc; color: #5a6c84; text-decoration: none; border-radius: 8px; text-align: center; font-weight: 600; border: 2px solid #e0e0e0;">
                    Сформировать
                </a>
            </div>
        </div>

        <div style="margin-top: 30px;">
            <a href="/up_1-master/public/hello"
               style="padding: 12px 24px; background: #f8f9fc; color: #5a6c84; text-decoration: none; border-radius: 8px; font-weight: 600; border: 2px solid #e0e0e0;">
                ← На главную
            </a>
        </div>
    </div>
</div>