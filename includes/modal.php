<!-- Shartnoma Modal -->
<div class="modal fade" id="shartnomaModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="process_form.php" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Shartnoma tuzish</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="text" name="ism" class="form-control mb-2" placeholder="Ism" required>
                <input type="text" name="familiya" class="form-control mb-2" placeholder="Familiya" required>
                <input type="text" name="viloyat" class="form-control mb-2" placeholder="Viloyat" required>
                <input type="text" name="tuman" class="form-control mb-2" placeholder="Tuman" required>
                <input type="tel" name="telefon" class="form-control mb-2" placeholder="Telefon" required>
                <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Yuborish</button>
            </div>
        </form>
    </div>
</div>