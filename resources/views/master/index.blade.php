@extends('layout')

@section('isi')
    <h2>Data {{ $type }}</h2>

    <form method="post" action="/master/{{ $type }}{{ $edit ? '/'.$edit->id : '' }}" class="box grid">
        @csrf
        @if ($type === 'produk' && $edit)
            <input type="hidden" name="stok_lama" value="{{ $edit->stok_gudang }}">
        @endif

        @foreach ($fields as $name => [$label])
            <label>
                {{ $label }}
                @if ($name === 'category_id')
                    <select name="{{ $name }}">
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}" @selected(old($name, $edit?->$name) == $c->id)>{{ $c->nama_kategori }}</option>
                        @endforeach
                    </select>
                    @elseif($name==='role')
    <select name="role" required>
        <option value="kasir" @selected(old('role', $edit?->role) === 'kasir')>Kasir</option>
        <option value="admin" @selected(old('role', $edit?->role) === 'admin')>Admin</option>
    </select>
                @else
                    <input
                        name="{{ $name }}"
                        type="{{ $name === 'password' ? 'password' : 'text' }}"
                        value="{{ $name === 'password' ? '' : ($name === 'stok_gudang' && $edit ? $edit->stok_gudang : old($name, $edit?->$name)) }}"
                    >
                @endif
            </label>
        @endforeach

        <div class="form-aksi">
            <button>{{ $edit ? 'Simpan perubahan' : 'Tambah' }}</button>
            @if ($edit)
                <a href="/master/{{ $type }}">Batal</a>
            @endif
        </div>
    </form>

    <div class="scroll">
        <table>
            <tr>
                @foreach ($fields as $name => [$label])
                    @if ($name !== 'password')
                        <th>{{ $label }}</th>
                    @endif
                @endforeach
                <th>Aksi</th>
            </tr>
            @foreach ($rows as $row)
                <tr>
                    @foreach ($fields as $name => $x)
                        @if ($name !== 'password')
                            <td>{{ $name === 'category_id' ? $row->category->nama_kategori : $row->$name }}</td>
                        @endif
                    @endforeach
                    <td>
                        <a href="?edit={{ $row->id }}">Ubah</a>
                        <form method="post" action="/master/{{ $type }}/{{ $row->id }}" style="display:inline" onsubmit="return confirm('Hapus data ini?')">
                            @csrf
                            @method('delete')
                            <button>Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
