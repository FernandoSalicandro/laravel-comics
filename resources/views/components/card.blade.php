@props(['thumb','title', 'index'])
<div class='card'>
    <a href="{{Route('comicdetails', ['index' => $index])}}">

        <div class="card-image-top">
            <img src="{{$thumb}}" alt="">
        </div>
        <p class="title">{{$title}}</p>

    </a>

</div>