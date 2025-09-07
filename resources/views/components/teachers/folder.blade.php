@foreach ($combinedData as $item)
<tr>
    <td>
        <div class="custom-control custom-checkbox">
            <input type="checkbox" class="custom-control-input" id="2474">
            <label class="custom-control-label" for="2474"></label>
        </div>
    </td>
    <td>
        <div class="avatar avatar-sm d-flex">
            @if (isset($item['name']))
                <i class="fe fe-folder f-2x"></i>
                <p class="mb-0 text-muted"><strong><a
                            href="{{ route('teacherFolder.show', $item['id']) }}">{{ $item['name'] }}</a></strong>
                </p>
            @else
                <i class="fe fe-file f-2x"></i>
                <p class="mb-0 text-muted">
                    <strong>{{ $item['filename'] }}</strong>
                </p>
            @endif
        </div>
    </td>
    <td>
        @if (isset($item['filename'])) 
            <p class="mb-0 text-muted">{{ isset($item['filesize']) ? $item['filesize'] . ' MB' : '0 MB' }}</p>
        @else 
            @if (isset($item['files']) && is_array($item['files']))
                <?php
                    $totalFileSize = array_sum(array_column($item['files'], 'filesize'));
                ?>
                <p class="mb-0 text-muted">{{ $totalFileSize }} MB</p>
            @else
                <p class="mb-0 text-muted">0 MB</p>
            @endif
        @endif
       
    </td>
    <td>
        <p class="mb-0 text-muted">
            @if (isset($item['created_at']))
                {{ \Carbon\Carbon::parse($item['created_at'])->format('Y-m-d') }}
            @else
                --
            @endif
        </p>
    </td>
    <td>
        @if (isset($item['filename']))
            <a href="{{ route('teacherFile.download', ['id' => $item['id']]) }}"
                class="btn btn-primary"
                style="width: 109px; padding: 4px 16px;">{{ trans('dashboard.Download') }}</a>
        @else
            <a href="{{ route('teacherFolder.download', ['id' => $item['id']]) }}"
                class="btn btn-primary"
                style="width: 109px; padding: 4px 16px;">{{ trans('dashboard.Download') }}</a>
        @endif
    </td>
    <td>
        <div class="actions">
            @if (isset($item['filename']))
                <a href="javascript:void(0);" class="delete-btn-file" data-id="{{ $item['id'] }}">
                    <img src="{{ asset('asset/assets/images/delete.png') }}" alt="">
                </a>
            @else
                <a href="javascript:void(0);" class="edit-btn-folder" data-toggle="modal" data-target="#folderEditModal{{ $item['id'] }}"
                    data-whatever="@mdo">
                    <img src="{{ asset('asset/assets/images/edit-solid.png') }}" alt="">
                </a>
                <a href="javascript:void(0);" class="delete-btn-folder" data-id="{{ $item['id'] }}">
                    <img src="{{ asset('asset/assets/images/delete.png') }}" alt="">
                </a>
            @endif
        </div>
        
    </td>
</tr>

@endforeach