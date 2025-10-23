document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('paymentForm');

    form.addEventListener('submit', function(event) {
        event.preventDefault();

        const formData = new FormData(form);

        fetch('process_order.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const paymentMethod = data.paymentMethod;
                const orderId = data.order_id;

                if (paymentMethod === 'CreditCard') {
                    window.location.href = 'credit.html?order_id=' + orderId;
                } else if (paymentMethod === 'BankTransfer') {
                    window.location.href = 'Banktransfer.html?order_id=' + orderId;
                } else {
                    alert('Order placed successfully');
                    // Redirect to a success page or perform other actions
                }
            } else {
                alert('Failed to process order: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    });
});
