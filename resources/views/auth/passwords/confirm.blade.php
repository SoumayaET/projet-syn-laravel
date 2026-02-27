@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Confirm Password') }}</div>

                <div class="card-body">
                    {{ __('Please confirm your password before continuing.') }}

                    <form method="POST" action="{{ route('password.confirm') }}">
                        @csrf

                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end">{{ __('Password') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password">

                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Confirm Password') }}
                                </button>

                                @if (Route::has('password.request'))
                                    <a class="btn btn-link" href="{{ route('password.request') }}">
                                        {{ __('Forgot Your Password?') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


public function up()
{
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('password');
        $table->string('role')->default('user'); // admin, owner, tourist, default user
        $table->timestamps();
    });
}

public function up()
{
    Schema::create('owners', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('phone')->nullable();
        $table->string('password');
        $table->enum('role', ['hotel_owner','cafe_owner','both']);
        $table->timestamps();
    });
}

public function up()
{
    Schema::create('destinations', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('location');
        $table->text('description')->nullable();
        $table->string('image_url')->nullable();
        $table->enum('category', ['beach','mountain','historical','cultural']);
        $table->timestamps();
    });
}

public function up()
{
    Schema::create('hotels', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('address');
        $table->integer('stars')->nullable();
        $table->string('phone')->nullable();
        $table->foreignId('destination_id')->constrained('destinations')->onDelete('cascade');
        $table->foreignId('owner_id')->constrained('owners')->onDelete('cascade');
        $table->timestamps();
    });
}

public function up()
{
    Schema::create('owners', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('phone')->nullable();
        $table->string('password');
        $table->enum('role', ['hotel_owner','cafe_owner','both']);
        $table->timestamps();
    });
}

public function up()
{
    Schema::create('destinations', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('location');
        $table->text('description')->nullable();
        $table->string('image_url')->nullable();
        $table->enum('category', ['beach','mountain','historical','cultural']);
        $table->timestamps();
    });
}

public function up()
{
    Schema::create('hotels', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('address');
        $table->integer('stars')->nullable();
        $table->string('phone')->nullable();
        $table->foreignId('destination_id')->constrained('destinations')->onDelete('cascade');
        $table->foreignId('owner_id')->constrained('owners')->onDelete('cascade');
        $table->timestamps();
    });
}

public function up()
{
    Schema::create('rooms', function (Blueprint $table) {
        $table->id();
        $table->foreignId('hotel_id')->constrained('hotels')->onDelete('cascade');
        $table->string('room_type');
        $table->integer('capacity');
        $table->decimal('price_per_night', 10, 2);
        $table->enum('availability_status', ['available','booked','maintenance'])->default('available');
        $table->timestamps();
    });
}

public function up()
{
    Schema::create('cafes', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('address');
        $table->string('phone')->nullable();
        $table->foreignId('destination_id')->constrained('destinations')->onDelete('cascade');
        $table->foreignId('owner_id')->constrained('owners')->onDelete('cascade');
        $table->string('opening_hours')->nullable();
        $table->decimal('average_price', 10, 2)->nullable();
        $table->timestamps();
    });
}

public function up()
{
    Schema::create('activities', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->text('description')->nullable();
        $table->decimal('price', 10, 2);
        $table->foreignId('destination_id')->constrained('destinations')->onDelete('cascade');
        $table->timestamps();
    });
}