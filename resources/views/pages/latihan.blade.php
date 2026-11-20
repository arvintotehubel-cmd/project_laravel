@extends('layouts.master')

@section('content')
    <h2>Daftar Mata Kuliah</h2>

    <ul>
        @foreach ($matakuliah as $matkul)
            <tr>
                <td>{{ $matkul[0] }}</td>
                <td>{{ $matkul[1] }}</td>
                <td>{{ $matkul[2] }}</td>
                <td><button>edit</button>
                    <button>delete</button>
            </td>
            </tr>
        @endforeach
    </ul>

    <button type="button" class="btn btn-warning">
        Edit
    </button>
@endsection
