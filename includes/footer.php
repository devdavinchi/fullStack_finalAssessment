<?php if (is_logged_in()): ?>
            </div> <!-- End Container -->
        </div> <!-- End Main Content -->
    </div> <!-- End Wrapper -->
<?php endif; ?>

<!-- popup box -->
<div id="customConfirmModal" class="custom-modal-overlay">
    <div class="custom-modal">
        <h3 style="margin-bottom:10px;">Wait!</h3>
        <p id="confirmMessage" class="modal-msg">Are you sure?</p>
        <div class="modal-actions">
            <button id="btnConfirmNo" class="btn-modal btn-cancel">Cancel</button>
            <button id="btnConfirmYes" class="btn-modal btn-confirm">Yes, Do it</button>
        </div>
    </div>
</div>

<script src="<?php echo BASE_URL; ?>/assets/js/script.js"></script>
</body>
</html>
