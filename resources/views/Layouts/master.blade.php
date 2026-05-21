<!DOCTYPE html>
<html>
<head>
    <title>Book Store</title>

    <style>

        body{
            margin:0;
            font-family:Arial;
            background:#f4f4f4;
        }

        .navbar{
            background:black;
            color:white;
            padding:15px;
        }

        .navbar h1{
            margin:0;
        }

        .container{
            width:90%;
            margin:auto;
            padding:20px;
        }

        .footer{
            background:black;
            color:white;
            text-align:center;
            padding:15px;
            margin-top:20px;
        }

        .card{
            background:white;
            padding:15px;
            border-radius:10px;
            margin-bottom:20px;
            box-shadow:0 0 5px gray;
        }

        .book-image{
            width:200px;
            height:200px;
            object-fit:cover;
        }

    </style>

</head>
<body>

    @include('components.navbar')

    <div class="container">
        @yield('content')
    </div>

    @include('components.footer')

</body>
</html>