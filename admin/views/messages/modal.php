<!-- Button trigger modal -->
<button type="button" class="btn btn-sm btn-outline-secondary view_ms" data-bs-toggle="modal" data-bs-target="#exampleModal<?= $val['id'] ?>" data-id="<?= $val['id'] ?>">
  View
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModal<?= $val['id'] ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Message from     <?= $val['name'] ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <?= $val['message'] ?>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
     
      </div>
    </div>
  </div>
</div>