Login Status:
@if($isLogin == 101)
    <span>101</span>
@elseif($isLogin == 102)
    <span>102</span>
@else
    <span>103</span>
@endif

<br> Result Status:
@switch($isLogin)
    @case(101)
        <span>101</span>
        @break
    @case(102)
        <span>102</span>
        @break
    @default
        <span>103</span>
@endswitch 






