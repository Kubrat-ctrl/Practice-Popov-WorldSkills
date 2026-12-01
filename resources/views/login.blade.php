<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Event Backend</title>
    <link href="{{ asset('assets/css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/custom.css') }}" rel="stylesheet">
</head>
<body>
<div class="container-fluid"><div class="row">
<main class="col-md-6 mx-sm-auto px-4">
    <div class="pt-3 pb-2 mb-3 border-bottom text-center"><h1 class="h2">WorldSkills Event Platform</h1></div>
    <form class="form-signin" method="POST" action="{{ route('login') }}">@csrf
        <h1 class="h3 mb-3 font-weight-normal">Please sign in</h1>
        @error('login')<div class="alert alert-danger">{{ $message }}</div>@enderror
        <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="Email" autofocus>
        <input type="password" name="password" class="form-control" placeholder="Password">
        <button class="btn btn-lg btn-primary btn-block" id="login" type="submit">Sign in</button>
    </form>
</main></div></div>
</body>
</html>
