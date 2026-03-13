<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Character</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="" style="background-color: rgb(243, 243, 243); height:120px; ">
        <div><h1 class="" style="padding-top:30px; padding-left:20px; font-weight:600;">Charater Dictionary</h1></div>
    </div>
    <div class="container d-flex flex-column w-75 pt-4">
        <div>
            <h2 class="" style="font-weight:600; font-size: 40px">Edit Character</h2>
        </div>
        <div class="pt-3">
            <form action="{{ route('character.update', $character) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="d-flex flex-column w-100 pt-2">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $character->name) }}" class="form-control" placeholder="Name">
                    @error('name')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="d-flex flex-column w-100 pt-2 ">
                    <label for="power">Power</label>
                    <input type="text" id="power" name="power" value="{{ old('power', $character->power) }}" class="form-control" placeholder="Power">
                    @error('power')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="d-flex flex-column w-100 pt-2">
                    <label for="universe">Universe</label>
                    <input type="text" id="universe" name="universe" value="{{ old('universe', $character->universe) }}" class="form-control" placeholder="Universe">
                    @error('universe')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="d-flex flex-row" style="padding-top: 30px;">
                    <button type="submit" class="btn btn-outline-secondary mr-2">Save Character</button>
                    <a href="{{ route('character.view') }}" class="btn btn-outline-danger">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.min.js"></script>
</body>
</html>