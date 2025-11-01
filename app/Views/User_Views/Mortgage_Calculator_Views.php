<div class="appointment mt-5 p-3 border rounded">
  <button class="btn btn-outline-theme w-100 mt-4" type="button"
          data-bs-toggle="collapse" data-bs-target="#mortgageCalculator">
    <h4>Mortgage Calculator</h4>
  </button>

  <div class="collapse mt-2" id="mortgageCalculator">
    <form id="mortgageForm" onsubmit="handleMortgage(event)">
      <h5><strong>Unit Price: ₱<span id="unitPriceDisplay"><?= number_format($unit['price']) ?></span></strong></h5>
      <p>Monthly Rent: <?= number_format(esc($unit['monthly_rent']), 2) ?></p>

      <label>Downpayment:</label>
      <input type="range" id="downPaymentAmount" min="0" max="2500000" step="50000" value="500000">
      <span id="dpDisplay">₱500,000</span>

      <div class="mt-4 mb-2">
        <label>Term (Years):</label>
        <select id="termYears" class="form-select" required>
          <option value="">Select term</option>
          <option value="5">5 years</option>
          <option value="10">10 years</option>
          <option value="15">15 years</option>
        </select>
      </div>

      <div class="d-flex justify-content-between">
        <button type="submit" class="btn btn-outline-theme mt-3">Compute</button>
        <button type="button" class="btn btn-outline-secondary mt-3" onclick="resetCalculator()">Reset</button>
      </div>
    </form>

    <div id="resultSection" class="mt-4 d-none">
      <h4>Computation Result</h4>
      <div id="printableArea">
        <p><strong>Unit Price:</strong> ₱<span id="unitPriceText"></span></p>
        <p><strong>Downpayment:</strong> ₱<span id="downPaymentText"></span> (<span id="downPercentText"></span>%)</p>
        <p><strong>Loan Amount:</strong> ₱<span id="loanAmountText"></span></p>
        <p><strong>Monthly Principal & Interest:</strong> ₱<span id="monthlyPrincipalText"></span></p>
        <p><strong>Monthly Taxes:</strong> ₱<span id="monthlyTaxText">1,500</span></p>
        <p><strong>Total Monthly Payment:</strong> ₱<span id="totalMonthlyText"></span></p>
      </div>
      <button onclick="window.print()" class="btn btn-outline-theme mt-2">Print</button>
    </div>
  </div>
</div>
