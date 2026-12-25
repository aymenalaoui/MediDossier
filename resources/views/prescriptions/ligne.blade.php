<div class="row g-2 mb-2 ligne">
    <div class="col-md-5"><input class="form-control" name="items[{{ $i }}][medicament]" value="{{ $item['medicament'] ?? '' }}" placeholder="Médicament (fictif)"></div>
    <div class="col-md-4"><input class="form-control" name="items[{{ $i }}][posologie]" value="{{ $item['posologie'] ?? '' }}" placeholder="Posologie"></div>
    <div class="col-10 col-md-2"><input class="form-control" name="items[{{ $i }}][duree]" value="{{ $item['duree'] ?? '' }}" placeholder="Durée"></div>
    <div class="col-2 col-md-1"><button type="button" class="btn btn-light text-danger w-100" data-retirer title="Retirer"><i class="bi bi-trash"></i></button></div>
</div>
