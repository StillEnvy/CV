<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plant Disease Detection</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

    <div class="hero">

        <div class="container">

            <nav class="navbar navbar-expand-lg">

                <a class="navbar-brand fw-bold text-success" href="#">

                    🌿 Plant Disease Detection

                </a>

            </nav>

            <div class="row align-items-center mt-5">

                <div class="col-lg-6">

                    <h1 class="display-5 fw-bold">

                        Plant Disease Detection System

                    </h1>

                    <p class="lead text-secondary">

                        Detect diseases on plant leaves using Deep Learning
                        based on EfficientNetB0.

                    </p>

                    <div class="badge-area">

                        <span class="badge bg-success">

                            EfficientNetB0

                        </span>

                        <span class="badge bg-primary">

                            TensorFlow

                        </span>

                        <span class="badge bg-dark">

                            Test Accuracy 97.86%

                        </span>

                    </div>

                </div>

                <div class="col-lg-6">

                    <div class="upload-card">

                        <form
                            action="{{ route('predict') }}"
                            method="POST"
                            enctype="multipart/form-data">

                            @csrf

                            <label class="upload-box">

                                <input
                                    type="file"
                                    id="image"
                                    name="image"
                                    accept="image/*"
                                    hidden
                                    required>

                                <div id="placeholder">

                                    <i class="fa-solid fa-cloud-arrow-up upload-icon"></i>

                                    <h4>

                                        Upload Leaf Image

                                    </h4>

                                    <p>

                                        JPG, PNG

                                    </p>

                                </div>

                                <img
                                    id="preview"
                                    class="img-fluid rounded">

                            </label>

                            <button
                                id="predictBtn"
                                class="btn btn-success btn-lg w-100 mt-4">

                                <i class="fa-solid fa-magnifying-glass"></i>

                                Predict Disease

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>

    @if(isset($result))

    <section class="result-section">

        <div class="container">

            <div class="result-card">

                <div class="row">

                    <div class="col-md-5">

                        <img
                            src="{{ asset('storage/'.$image) }}"
                            class="img-fluid rounded">

                    </div>

                    <div class="col-md-7">

                        <h2 class="mb-3">

                            Prediction Result

                        </h2>

                        <div class="result-item">

                            <label>

                                Disease

                            </label>

                            <h4>

                                {{ $result['class'] }}

                            </h4>

                        </div>

                        <div class="result-item">

                            <label>

                                Confidence

                            </label>

                            <div class="progress mt-2">

                                <div
                                    class="progress-bar bg-success"
                                    style="width:{{ $result['confidence'] }}%">

                                    {{ number_format($result['confidence'],2) }} %

                                </div>

                            </div>

                        </div>

                        @if(isset($result['description']))

                        <div class="result-item mt-4">

                            <label>

                                Description

                            </label>

                            <p>

                                {{ $result['description'] }}

                            </p>

                        </div>

                        @endif

                        @if(isset($result['solution']))

                        <div class="result-item">

                            <label>

                                Recommendation

                            </label>

                            <p>

                                {{ $result['solution'] }}

                            </p>

                        </div>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </section>

    @endif

    <script src="{{ asset('js/app.js') }}"></script>

</body>

</html>