$(document).ready(function () {

    const clover = new Clover('86ea477483010755fe4a948d023191bf', {
        merchantId: 'K09GVQTY50RJ1',
        locale: 'en-US',
    });

    const elements = clover.elements();
    const form = document.getElementById('payment-form');
    const displayError = document.getElementById('card-response');

    const styles = {
        input: {
            'font-size': '16px',
            'background': 'none',
        }
    };

    // Create elements
    const cardNumber = elements.create('CARD_NUMBER', styles);
    const cardName = elements.create('CARD_NAME', styles);
    const cardDate = elements.create('CARD_DATE', styles);
    const cardCvv = elements.create('CARD_CVV', styles);
    const cardPostalCode = elements.create('CARD_POSTAL_CODE', styles);
    const cardStreetAddress = elements.create('CARD_STREET_ADDRESS', styles);

    // Mount elements
    cardNumber.mount('#card-number');
    cardName.mount('#card-name');
    cardDate.mount('#card-date');
    cardCvv.mount('#card-cvv');
    cardPostalCode.mount('#card-postal-code');
    cardStreetAddress.mount('#card-street-address');

    // Debug listeners (optional)
    [cardNumber, cardName, cardDate, cardCvv, cardPostalCode, cardStreetAddress]
    .forEach((el, index) => {
        el.addEventListener('change', function (event) {
            console.log(`Element ${index} change`, event);
        });
    });

    // Submit handler
    form.addEventListener('submit', function(event) {
        event.preventDefault();

        displayError.textContent = "Processing...";

        clover.createToken()
            .then(function(result) {

                if (result.errors) {
                    displayError.textContent = Object.values(result.errors).join(", ");
                    return;
                }

                console.log("Clover token:", result.token);

                cloverTokenHandler(result.token);
            })
            .catch(function(err) {
                console.error(err);
                displayError.textContent = "Unexpected error occurred";
            });
    });

    function cloverTokenHandler(token) {
        // Get the amount from your form input
        const amount = document.getElementById('amount-input').value; // Adjust selector if needed
        
        // Send token and amount to backend via AJAX
        $.ajax({
            type: 'POST',
            url: '/clover/clover/clover_actions.php',
            data: {
                action: 'processPayment',
                cloverToken: token,
                amount: amount
            },
            cache: false,
            success: function (response) {
                console.log("Payment processed:", response);
                displayError.textContent = "Payment successful!";
                // Optionally redirect or update UI based on response
            },
            error: function (err) {
                console.error("Payment error:", err);
                displayError.textContent = "Payment failed. Please try again.";
            }
        });
    }

    // Backend call example
    function getCloverData() {
        $.ajax({
            type: 'POST',
            url: `/clover/clover/clover_actions.php`,
            data: {
                action: 'getCloverData'
            },
            cache: false,
            success: function (response) {
                console.log("Clover backend response:", response);
            },
            error: function (err) {
                console.error("Error fetching Clover data:", err);
            }
        });
    }

    getCloverData();

    $('#getCredentialsBtn').click(function () {
        getCloverData();
    });

});