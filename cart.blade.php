@extends('layout')
@section('title', 'Keranjang belanja')
@section('content')

<body>


  <!-- Shopping Cart -->
  <section class="py-5">
    <div class="container">
      <h2 class="mb-4 fw-bold">Shopping Cart</h2>

      <div class="table-responsive">
        <table class="table table-bordered align-middle text-center">
          <thead class="table-dark">
            <tr>
              <th scope="col">Product</th>
              <th scope="col">Price</th>
              <th scope="col">Quantity</th>
              <th scope="col">Total</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody>
            <!-- Item 1 -->
            <tr>
              <td>Laptop</td>
              <td>$799</td>
              <td>
                <input type="number" class="form-control text-center" value="1" min="1" style="width:80px;">
              </td>
              <td>$799</td>
              <td>
                <button class="btn btn-sm btn-primary">Update</button>
                <button class="btn btn-sm btn-danger">Remove</button>
              </td>
            </tr>

            <!-- Item 2 -->
            <tr>
              <td>Headphones</td>
              <td>$199</td>
              <td>
                <input type="number" class="form-control text-center" value="2" min="1" style="width:80px;">
              </td>
              <td>$398</td>
              <td>
                <button class="btn btn-sm btn-primary">Update</button>
                <button class="btn btn-sm btn-danger">Remove</button>
              </td>
            </tr>

          </tbody>
        </table>
      </div>

      <!-- Cart Summary -->
      <div class="row justify-content-end mt-4">
        <div class="col-md-4">
          <div class="card shadow-sm">
            <div class="card-body">
              <h5 class="fw-bold">Cart Summary</h5>
              <p class="d-flex justify-content-between">
                <span>Subtotal:</span> <span class="fw-bold">$1197</span>
              </p>
              <p class="d-flex justify-content-between">
                <span>Shipping:</span> <span class="fw-bold">$20</span>
              </p>
              <hr>
              <p class="d-flex justify-content-between fs-5 fw-bold">
                <span>Total:</span> <span>$1217</span>
              </p>
              <a href="#" class="btn btn-success w-100">Proceed to Checkout</a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  @endsection

