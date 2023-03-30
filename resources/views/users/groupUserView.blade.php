@foreach ($users as $user)
    <div class="d-flex mb-2">
        <div><button type="button" onclick="deleteGroupUser('{{ $user['id'] }}','{{json_encode($group)}}')">
                <i class="fa fa-trash" style="color: #da6363"></i>
            </button></div>
        <div class="ml-auto">{{ $user['name'] }}</div>
    </div>
@endforeach
