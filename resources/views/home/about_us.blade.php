<!-- About Us Modal -->
<div class="modal fade" id="aboutUsModal" tabindex="-1" aria-labelledby="aboutUsLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content p-4" style="border-radius: 16px; background: linear-gradient(to right, #e0f7fa, #fce4ec); box-shadow: 0 5px 25px rgba(0,0,0,0.1);">
      
      <!-- Header -->
      <div class="modal-header border-0">
        <h4 class="modal-title fw-bold text-primary w-100 text-center" id="aboutUsLabel">
          👨‍⚕️ About Dr. Llagas Clinic
        </h4>
        <button type="button" class="btn-close position-absolute end-0 me-3 mt-3" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <!-- Body -->
      <div class="modal-body px-4 pb-4">
        <p class="fs-5 text-dark text-center mb-3">
          At <strong>Dr. Llagas Clinic</strong>, we care for every stage of life—from infants to children and adolescents. Our warm and trusted approach ensures not just treatment, but comfort and confidence for the whole family.
        </p>
        <p class="fs-5 text-dark text-center">
          With compassionate care and expert medical service, we make your family’s health our priority.
        </p>
      </div>
      
      <!-- Footer -->
      <div class="modal-footer border-0 justify-content-center">
        <a href="{{ route('mainhomepage') }}" class="btn btn-outline-primary px-4">Back to Home</a>
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    const aboutModal = new bootstrap.Modal(document.getElementById('aboutUsModal'));
    aboutModal.show();
  });
</script>