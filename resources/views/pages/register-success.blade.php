<x-layouts.index>
    <!-- Title -->
    <x-slot name="metaTitle">
        Register - Success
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
            <h2 class="mb-3 ">🚀 Welcome to your Free Trial!</h2>
            <p class="lead">You’re all signed up! Our team will reach out via email soon with more details. We’re excited for you to experience all we have to offer get ready for an amazing start!.</p>
            <hr>
            <p class="mb-4">Our team will be in touch with you soon via email.</p>
            <a href="{{ route('home') }}" class="btn theme-default-btn" style="width:150px">Back to Home</a>
        </div>
    </div>
</x-layouts.index>