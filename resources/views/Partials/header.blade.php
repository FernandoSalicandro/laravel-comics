<header class="header">
    <div class="logo"><img src="{{Vite::asset('resources/img/dc-logo.png')}}" alt=""></div>
    <div class="header-nav-links">
        <ul class="d-flex justify-content-around align-items-center gap-2">
            <li class="{{Route::is('characters') ? 'active' : 'in-active'}}"><a href="">CHARACTERS</a></li>
            <li class="{{Route::is('comics') ? 'active' : 'in-active'}}"> <a href="{{Route('comics')}}">COMICS</a></li>
            <li class="{{Route::is('movies') ? 'active' : 'in-active'}}"><a href="">MOVIES</a></li>
            <li class="{{Route::is('tv') ? 'active' : 'in-active'}}"><a href="">TV</a></li>
            <li class="{{Route::is('games') ? 'active' : 'in-active'}}"><a href="">GAMES</a></li>
            <li class="{{Route::is('collectibles') ? 'active' : 'in-active'}}"><a href="">COLLECTIBLES</a></li>
            <li class="{{Route::is('videos') ? 'active' : 'in-active'}}"><a href="">VIDEOS</a></li>
            <li class="{{Route::is('fans') ? 'active' : 'in-active'}}"><a href="">FANS</a></li>
            <li class="{{Route::is('news') ? 'active' : 'in-active'}}"><a href="">NEWS</a></li>
            <li class="{{Route::is('shop') ? 'active' : 'in-active'}}"><a href="">SHOP</a></li>
        </ul>
    </div>
</header>