// Client-side validation for order and feedback forms
(function(){
  const orderForm = document.getElementById('orderForm');
  if (orderForm) {
    orderForm.addEventListener('submit', function(e){
      // Basic checks beyond HTML5
      const type = document.getElementById('order_type').value;
      const addr = document.getElementById('address').value.trim();
      if (type === 'Delivery' && addr.length < 5) {
        e.preventDefault();
        alert('Please enter a valid delivery address.');
        return;
      }
      // Ensure at least one checked with qty>0
      const rows = orderForm.querySelectorAll('.item-row');
      let ok = false;
      rows.forEach(row => {
        const checkbox = row.querySelector('input[type=checkbox]');
        const qty = row.querySelector('input[type=number]');
        if (checkbox.checked && parseInt(qty.value,10) > 0) ok = true;
      });
      if (!ok) {
        e.preventDefault();
        alert('Please select at least one item with quantity > 0.');
      }
    });
  }

  const feedbackForm = document.getElementById('feedbackForm');
  if (feedbackForm) {
    feedbackForm.addEventListener('submit', function(e){
      const rating = parseInt(document.getElementById('rating').value,10);
      if (isNaN(rating) || rating < 1 || rating > 5) {
        e.preventDefault();
        alert('Rating must be between 1 and 5.');
      }
    });
  }
})();