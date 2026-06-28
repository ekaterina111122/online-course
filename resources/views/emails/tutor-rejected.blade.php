<p>Здравствуйте, {{ $user->first_name }}!</p>

<p>К сожалению, ваш диплом не прошёл проверку. Пожалуйста, свяжитесь с администрацией для уточнения деталей.</p>

<p>Вы можете загрузить другой диплом, отредактировав профиль после входа в систему.</p>

<a href="{{ route('login') }}" style="background-color: #e74c3c; color: white; padding: 10px 20px; text-decoration: none; border-radius: 25px;">Войти</a>