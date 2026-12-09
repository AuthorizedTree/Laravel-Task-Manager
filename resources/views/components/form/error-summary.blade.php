@if ($errors->any())

    <div class="alert alert-danger" role="alert">

        <h2 class="h6 font-weight-bold">
            Please correct the following errors:
        </h2>

        <ul class="mb-0">

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif
