@if ($errors->any())

    <x-ui.alert
        type="danger"
        title="Please correct the following errors:"
        :dismissible="false"
        id="validationErrorSummary"
        class="app-validation-summary"
    >

        <ul class="validation-error-list mb-0">

            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </x-ui.alert>

@endif
