<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Selfwork Rotte Parametriche</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Navbar</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="/">Home page</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/chi-siamo">Chi Siamo</a>
        </li>        
        <li class="nav-item">
          <a class="nav-link" href="/servizi">Servizi</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
<h1>Servizi del Blog
</h1>
<div class="container-fluid">
    <div class="row">
        @foreach ($articoli as $articolo)
        <div class="col-12 col-md-3">
            <section class="card" style="max-width: 320px">
            <img src="https://picsum.photos/320/200" class="card-img-top img-fluid" alt="Immagine casuale">
            <div class="card-body">
                <h4 class="card-title">{{ $articolo['title'] }}</h4>
                <p class="card-text">{{ $articolo['content'] }}</p>
                <a href="{{route('articoli', ['id' => $articolo['id']])}}" class="btn-solid theme-primary">Go somewhere</a>
            </div>
            </section>
        
        </div>
        @endforeach
        
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>