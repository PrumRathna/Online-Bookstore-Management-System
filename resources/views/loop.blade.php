@foreach($data as $item)
    {{ $loop->index }} - {{ $item['price'] }}- {{ $item['title'] }}
    <br>
@endforeach