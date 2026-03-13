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
        <div>
            <h2 class="" style="font-weight:600; font-size: 40px">Create Characters</h2>
        </div>
        <div class="pt-3">
            <form action="{{ route('character.store') }}" method="POST">
                @csrf

                <div class="d-flex flex-column w-100 pt-2">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control" placeholder="Name">
                    @error('name')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="d-flex flex-column w-100 pt-2 ">
                    <label for="power">Power</label>
                    <input type="text" id="power" name="power" value="{{ old('power') }}" class="form-control" placeholder="Power">
                    @error('power')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="d-flex flex-column w-100 pt-2">
                    <label for="universe">Universe</label>
                    <input type="text" id="universe" name="universe" value="{{ old('universe') }}" class="form-control" placeholder="Universe">
                    @error('universe')<small class="text-danger">{{ $message }}</small>@enderror
                </div>
                <div class="d-flex flex-row" style="padding-top: 30px;">
                    <div>
                        <button type="submit" class="btn btn-outline-secondary d-flex align-items-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-plus-circle mr-2" viewBox="0 0 16 16">
                                <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                                <path d="M8 4a.5.5 0 0 1 .5.5v3h3a.5.5 0 0 1 0 1h-3v3a.5.5 0 0 1-1 0v-3h-3a.5.5 0 0 1 0-1h3v-3A.5.5 0 0 1 8 4"/>
                            </svg>
                            Add character
                        </button>
                    </div>
                    <div style="padding-left:10px ;">
                       <a href="{{ route('character.view') }}" class="btn btn-outline-danger">Cancel</a>
                    </div>
                </div>
            </form>
           
        <div>
        </div>
    </div>
</body>
</html>