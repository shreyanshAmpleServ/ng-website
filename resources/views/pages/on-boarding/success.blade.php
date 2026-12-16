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
            <h2 class="mb-3 ">🚀 We're thrilled to have you with us!</h2>
            <p class="lead">Your journey starts now - and we're here to make every step simple, meaningful, and uniquely yours.</p>
            <hr>
            <p class="mb-4 font-weight-bold">Your account has been successfully created. Below are your login details:</p>

            @php $url = str_replace('sub_domain_name', request('sub-domain'), env('ON_BOARDING_DOMAIN_URL_PREVIEW')); @endphp

           
            <p class="mb-4"><b>Username:</b> {{ env('ON_BOARDING_DEFAULT_USERNAME') }} </p>  
            <p class="mb-4"><b>Password: </b> {{ env('ON_BOARDING_DEFAULT_PASSWORD') }} </p>

            <a href="{{ $url }}" class="btn theme-default-btn" style="width:150px">Login</a> <br> <br>
            <a class="mt-2" href="{{ $url }}" > {{ $url }}</a>  
          
        </div>
    </div>
</x-layouts.index>