
<h1>Hello {{ $name }}</h1>
<p>Laravel Routing  Example Successfully Completed!</p>
 
<!--this example is named -->
<a href="/">first</a>
<a href="/read/1000">read</a>

<br><br>{{5 + 35}}

<br><br>{{"hello my name is dhyan !!"}}

<br><br>{!!"<h1>HELLO MY NAME IS DHYAN</h1>"!!}

<br><br>{!!"<script>alert('hello my fans')</script>"!!}

<br><br>@php
   $hello = "hello my all fans"
@endphp

{{$hello}}

<br><br> @php

$name = array("dhyan","prashuk","kashyap","jay","pranshu");

@endphp

<ul>
@foreach ($name  as $n)
   @if($loop->first)
    <li style="color:red;">-{{$n}}</li>
   @elseif($loop->last)
   <li style="color: blueviolet">{{$n}}</li> 
    @endif
@endforeach
</ul>