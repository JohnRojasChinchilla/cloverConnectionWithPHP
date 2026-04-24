<div class="container mt-5">
    <h1>
        Clover - Ejemplo de integración con Clover API
    </h1>
    <p>
        Creando una orden, obteniendo tenders y procesando un pago...
    </p>
</div>
<form id="payment-form" class="container p-5 mb-4 bg-light border rounded" method="POST">
    <div class="form-row top-row">
        <div id="amount" class="field card-number">
            <input id="amount-input" name="amount" placeholder="Amount">
        </div>
    </div>

    <div class="form-row top-row clover-input">
        <div id="card-number" class="field card-number"></div>
        <div class="input-errors" id="card-number-errors" role="alert"></div>
    </div>

    <div class="form-row clover-input">
        <div id="card-name" class="field third-width"></div>
        <div class="input-errors" id="card-name-errors" role="alert"></div>
    </div>

    <div class="form-row clover-input">
        <div id="card-date" class="field third-width"></div>
        <div class="input-errors" id="card-date-errors" role="alert"></div>
    </div>

    <div class="form-row clover-input">
        <div id="card-cvv" class="field third-width"></div>
        <div class="input-errors" id="card-cvv-errors" role="alert"></div>
    </div>

    <div class="form-row clover-input">
        <div id="card-postal-code" class="field third-width"></div>
        <div class="input-errors" id="card-postal-code-errors" role="alert"></div>
    </div>

    <div class="form-row clover-input">
        <div id="card-street-address" class="field third-width"></div>
        <div class="input-errors" id="card-street-address-errors" role="alert"></div>
    </div>

    <div id="card-response" role="alert"></div>

    <div class="button-container">
        <button class="btn btn-success w-100">
            Submit Payment
        </button>
    </div>
</form>