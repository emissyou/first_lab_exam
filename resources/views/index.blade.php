<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="" style="background-color: rgb(243, 243, 243); height:120px; ">
        <div><h1 class="" style="padding-top:30px; padding-left:20px; font-weight:600;">Charater Dictionary</h1></div>
    </div>
    <div class="container d-flex flex-column w-75 pt-4">
        @if(session('success'))
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @endif

        <div>
            <h2 class="" style="font-weight:bold; font-size: 40px">Characters</h2>
        </div>
        <div class="pt-3 d-flex align-items-center">
            <a href="{{ route('character.add') }}" class="btn btn-outline-secondary d-flex align-items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle mr-2" viewBox="0 0 16 16">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                    <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
                </svg>
                Create character
            </a>
        </div>

        <div class="pt-4">
            @if($characters->isEmpty())
                <p>No characters added yet.</p>
            @else
                <div class="row">
                    @foreach($characters as $character)
                        <div class="col-12 mb-3">
                            <div class="card " style="border-radius: 15px;">
                                <div class="card-body d-flex justify-content-between align-items-start ">
                                    <div>
                                        <h3 class="card-title mb-1">{{ $character->name }}</h3>
                                        <p class="mb-1">{{ $character->power }}</p>
                                        <small class="text-muted">{{ $character->universe }}</small>
                                    </div>
                                    <div class="dropdown">
                                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="actionsDropdown{{ $character->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Actions
                                        </button>
                                        <div class="dropdown-menu" aria-labelledby="actionsDropdown{{ $character->id }}">
                                            <a class="dropdown-item" href="{{ route('character.edit', $character) }}">Edit</a>
                                            <form action="{{ route('character.destroy', $character) }}" method="POST" onsubmit="return confirm('Delete this character?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.min.js"></script>
</body>
</html>