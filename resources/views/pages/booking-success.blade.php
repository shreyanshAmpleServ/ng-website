<x-layouts.index>
    <!-- Title -->
    <x-slot name="metaTitle">
        Demo - Success
    </x-slot>

    @once
        @push('styles')
        <style>
    body {
      background-color: #f8f9fa;
    }
    .success-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card-success {
      padding: 30px;
      text-align: center;
      border-radius: 10px;
      background-color: #fff;
      box-shadow: 0 0 20px rgba(0,0,0,0.05);
    }
    .success-icon {
      font-size: 60px;
      color: var(--brand);
      margin-bottom: 20px;
    }
  </style>
        @endpush
    @endonce

    <div class="container-fluid mt-5 mt-lg-0 pt-4">
        <div class="card-success col-md-6 col-sm-10 mx-auto pt-0">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2 class="mb-3 ">Demo Booking Confirmed!</h2>
            <p class="lead">Our team will reach out to you shortly with more details.</p>
            <hr>
            <p class="mb-4">Thank you for choosing our service.</p>
            <a href="{{ route('home') }}" class="btn theme-default-btn" style="width:150px">Back to Home</a>
        </div>
    </div>
</x-layouts.index>