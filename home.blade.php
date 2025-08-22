@extends('layout')
@section('title', 'E-commerce website')
@section('content')


<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>E-commerce Store</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>


  <!-- Hero Banner -->
  <section class="bg-light py-5 text-center">
    <div class="container">
      <h1 class="fw-bold">Welcome to MyShop</h1>
      <p class="lead">Find the best products with great deals!</p>
      <a href="#" class="btn btn-primary btn-lg">Shop Now</a>
    </div>
  </section>

  <!-- Product List -->
  <section class="py-5">
    <div class="container">
      <h2 class="mb-4 text-center fw-bold">Featured Products</h2>
      <div class="row g-4">

        <!-- Product Card -->
        <div class="col-md-3">
          <div class="card h-100 shadow-sm">
            <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Product 1">
            <div class="card-body">
              <h5 class="card-title">Laptop</h5>
              <p class="card-text">Powerful laptop for work and gaming.</p>
              <p class="fw-bold text-primary">$799</p>
              <a href="#" class="btn btn-outline-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>

        <!-- Product Card -->
        <div class="col-md-3">
          <div class="card h-100 shadow-sm">
            <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Product 2">
            <div class="card-body">
              <h5 class="card-title">Headphones</h5>
              <p class="card-text">High-quality wireless headphones.</p>
              <p class="fw-bold text-primary">$199</p>
              <a href="#" class="btn btn-outline-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>

        <!-- Product Card -->
        <div class="col-md-3">
          <div class="card h-100 shadow-sm">
            <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Product 3">
            <div class="card-body">
              <h5 class="card-title">Smartphone</h5>
              <p class="card-text">Latest model with amazing features.</p>
              <p class="fw-bold text-primary">$499</p>
              <a href="#" class="btn btn-outline-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>

        <!-- Product Card -->
        <div class="col-md-3">
          <div class="card h-100 shadow-sm">
            <img src="https://via.placeholder.com/300x200" class="card-img-top" alt="Product 4">
            <div class="card-body">
              <h5 class="card-title">Smartwatch</h5>
              <p class="card-text">Track your fitness and stay connected.</p>
              <p class="fw-bold text-primary">$149</p>
              <a href="#" class="btn btn-outline-primary w-100">Add to Cart</a>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>


  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>


@endsection

