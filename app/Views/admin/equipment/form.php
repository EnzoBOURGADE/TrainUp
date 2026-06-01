<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h1 class="h3">
                    <?php if (isset($equipment['id'])) : ?>
                        Modification d’un équipement
                    <?php else: ?>
                        Création d’un équipement
                    <?php endif; ?>
                </h1>
            </div>
            <?= form_open('admin/equipment/save') ?>
            <?php if (isset($equipment['id'])) : ?>
                <input type="hidden" name="id" value="<?= $equipment['id'] ?>">
            <?php endif; ?>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-10 mb-3 form-floating">
                        <input type="text" class="form-control" name="name"
                               value="<?= $equipment['name'] ?? '' ?>"
                               placeholder="Nom de l'équipement" required>
                        <label for="name">Nom de l'équipement</label>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-10 mb-3 form-floating">
                        <textarea class="form-control" name="description" placeholder="Description"><?= $equipment['description'] ?? '' ?></textarea>
                        <label for="description">Description</label>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-10 mb-3 form-floating">
                        <select class="form-select" name="categories">
                            <?php foreach($catégories as $cat) :
                            echo "<option>" . $cat['name'] . "</option>";
                            endforeach;
                            ?>
                        </select>
                        <label for="categories">Categories</label>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a class="text-light btn btn-danger" href="./admin/equipment">
                    <i class="fa-solid fa-left-long"></i>
                    Retour
                </a>
                <button type="reset" class="btn btn-secondary">
                    <i class="fa-solid fa-rotate-left"></i>
                    Réinitialiser
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i>
                    Enregistrer
                </button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>
