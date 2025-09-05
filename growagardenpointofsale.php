<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Grow a Garden POS System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: #f7f9fc;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .card {
      max-width: 480px;
      margin: 50px auto;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    .card-header {
      background: linear-gradient(90deg, #4CAF50, #2E7D32);
      color: white;
      font-weight: 600;
      font-size: 1.5rem;
      text-align: center;
      border-top-left-radius: 12px;
      border-top-right-radius: 12px;
    }
    label {
      font-weight: 600;
      color: #2E7D32;
    }
    .form-select, .form-control {
      border-radius: 8px;
      padding: 0.5rem 0.75rem;
      font-size: 1rem;
    }
    .btn-submit {
      background: #2E7D32;
      border: none;
      padding: 0.6rem 1.6rem;
      font-size: 1.1rem;
      border-radius: 8px;
      transition: background 0.3s ease;
      width: 100%;
    }
    .btn-submit:hover {
      background: #27632a;
    }
  </style>
</head>
<body>

<div class="card shadow-sm">
  <div class="card-header"> Grow a garden Shop  </div>
  <div class="card-body">
    <form action="gagsummary.php" method="POST" id="pos-form" novalidate>
      <div class="mb-4">
        <label for="productname" class="form-label">Product</label>
        <select name="product_name" id="productname" class="form-select" required>
          <option value="" disabled selected>Select a product</option>
          <option value="Plant">Plant</option>
          <option value="Pet">Pet</option>
          <option value="Shackle">Shackle</option>
        </select>
      </div>
      <div class="mb-4">
        <label for="brand" class="form-label">Type / Species</label>
        <select name="brand" id="brand" class="form-select" required>
          <option value="" disabled selected>Select type/species</option>
          <optgroup label="Plants">
            <option value="Rose">Rose ($10)</option>
            <option value="Cactus">Cactus ($7.50)</option>
            <option value="Fern">Fern ($5)</option>
          </optgroup>
          <optgroup label="Pets">
            <option value="Dog">Dog ($150)</option>
            <option value="Cat">Cat ($120)</option>
            <option value="Bird">Bird($10)</option>
          </optgroup>
          <optgroup label="Shackles">
            <option value="Leather Shackle">Leather Shackle ($25)</option>
            <option value="Metal Shackle">Metal Shackle ($35)</option>
            <option value="Nylon Shackle">Nylon Shackle ($15)</option>
          </optgroup>
        </select>
      </div>
      <div class="mb-4">
        <label for="quantity" class="form-label">Quantity</label>
        <input type="number" name="quantity"id="quantity"class="form-control"min="1"value="1"required />
      </div>
      <div class="mb-4">
         <label for="payment" class="form-label">Payment Amount</label>
        <input type="number"name="payment" id="payment"class="form-control"min="0"step="0.01"placeholder="Enter payment amount"required/>
      </div>
      <button type="submit" class="btn-submit">Calculate Total</button>
    </form>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  const productSelect = document.getElementById('productname');
  const brandSelect = document.getElementById('brand');
  const optionsByProduct = {
    Plant: [
      { value: 'Rose', text: 'Rose ($10)' },
      { value: 'Cactus', text: 'Cactus ($7.50)' },
      { value: 'Fern', text: 'Fern ($5)' },
    ],
    Pet: [
      { value: 'Dog', text: 'Dog ($150)' },
      { value: 'Cat', text: 'Cat ($120)' },
      { value: 'Bird', text: 'Bird($10)' },
    ],
    Shackle: [
      { value: 'Leather Shackle', text: 'Leather Shackle ($25)' },
      { value: 'Metal Shackle', text: 'Metal Shackle ($35)' },
      { value: 'Nylon Shackle', text: 'Nylon Shackle ($15)' },
    ],
  };
  productSelect.addEventListener('change', () => {
    const selectedProduct = productSelect.value;
    brandSelect.innerHTML = '';
    const defaultOption = document.createElement('option');
    defaultOption.value = '';
    defaultOption.text = 'Select type/species';
    defaultOption.disabled = true;
    defaultOption.selected = true;
    brandSelect.appendChild(defaultOption);
    if (optionsByProduct[selectedProduct]) {
      optionsByProduct[selectedProduct].forEach(opt => {
        const optionElement = document.createElement('option');
        optionElement.value = opt.value;
        optionElement.text = opt.text;
        brandSelect.appendChild(optionElement);
      });
    }
  });
</script>
</body>
</html>
