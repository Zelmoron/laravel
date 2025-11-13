<header style="border-bottom: 1px solid #e5e7eb; padding: 16px 0;">
    <div class="container" style="display: flex; justify-content: space-between; align-items: center;">
        <h1 style="font-size: 18px; font-weight: 500; color: #1a1a1a;">Laravel Форма</h1>
        <nav>
            <ul style="list-style: none; display: flex; gap: 24px; align-items: center;">
                <li>
                    <a href="{{ route('home') }}" style="color: #4b5563; text-decoration: none; font-size: 14px; transition: color 0.2s;"
                       onmouseover="this.style.color='#1a1a1a'"
                       onmouseout="this.style.color='#4b5563'">
                        Главная
                    </a>
                </li>
                <li>
                    <a href="{{ route('form.show') }}" style="color: #4b5563; text-decoration: none; font-size: 14px; transition: color 0.2s;"
                       onmouseover="this.style.color='#1a1a1a'"
                       onmouseout="this.style.color='#4b5563'">
                        Форма
                    </a>
                </li>
                <li>
                    <a href="{{ route('data.show') }}" style="color: #4b5563; text-decoration: none; font-size: 14px; transition: color 0.2s;"
                       onmouseover="this.style.color='#1a1a1a'"
                       onmouseout="this.style.color='#4b5563'">
                        Данные
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</header>