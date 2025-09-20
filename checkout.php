<?php include 'header.php'; ?>

<div class="container checkout-section">
  <h2 class="checkout-title">Checkout</h2>
  <div class="row">
    
    <!-- Address Card (Left) -->
    <div class="col-md-7">
      <div class="address-box">
        <div class="address-header">
          <strong>Manisha Jaiswal</strong>
          <a href="#" class="edit-link" data-toggle="modal" data-target="#editModal">Edit</a>
        </div>
        <p>Sriram Nagar Kondapur, Hi-Tech City, Hyderabad Pincode - 853204</p>
        <p>+914567834</p>
      </div>
    </div>

    <!-- Order Summary Card (Right) -->
    <div class="col-md-5">
      <div class="summary-box">
        <p><strong>Subtotal (3 Items):</strong> 61,629.00</p>
        <p>Total Product Price <span class="plus">+ $1213</span></p>
        <p class="discount">Total Discounts <span class="minus">- $121</span></p>

        <p class="order-total"><strong>Order Total</strong> <span>$1001</span></p>

        <div class="success-msg">
          <i class="fa fa-check-circle"></i> Yay! Your total discount is ₹128
        </div>

        <button class="place-order-btn">Place Order</button>
      </div>
    </div>

  </div>
</div>
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title" id="editModalTitle">Edit Item</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
      <div class="modal-body">
        <!-- Your form or content here -->
        <p>Edit the content inside this modal.</p>
      </div>
      
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
      
    </div>
  </div>
</div>




<?php include 'footer.php'; ?>