<div class="table-responsive p-20">
    <div class="alert alert-danger d-none" id="custom-module-alert"></div>

    @includeIf('languagepack::module-activated-alert')
    @include('custom-modules.sections.universal-bundle')

    <x-table class="table-bordered table-hover custom-modules-table" headType="thead-light">
        <x-slot name="thead">
            <th>@lang('app.name')</th>
            <th>@lang('app.moduleVersion')</th>
            <th class="text-right">@lang('app.status')</th>
        </x-slot>

        @forelse ($allModules as $key => $module)
            <tr>
                <td><span>{{ $key }}</span></td>
                <td>
                    @if (file_exists($module->getPath() . '/version.txt'))
                        @include('custom-modules.sections.version')
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td class="text-right">
                    <div class="custom-control custom-switch ml-2 d-inline-block" data-toggle="tooltip"
                         data-original-title="@lang('app.moduleSwitchMessage', ['name' => $module])">
                        <input type="checkbox" @checked(in_array($module, $worksuitePlugins))
                               class="custom-control-input change-module-status"
                               id="module-{{ $key }}" data-module-name="{{ $module }}">
                        <label class="custom-control-label cursor-pointer" for="module-{{ $key }}"></label>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3">
                    <x-cards.no-record icon="calendar" :message="__('messages.noRecordFound')"/>
                </td>
            </tr>
        @endforelse
    </x-table>
</div>

<script>
    $('body').on('change', '.change-module-status', function () {
        const module = $(this).data('module-name');
        const moduleStatus = $(this).is(':checked') ? 'active' : 'inactive';
        let url = "{{ route('custom-modules.update', ':module') }}";
        url = url.replace(':module', module);

        $('#custom-module-alert').addClass('d-none');

        $.easyAjax({
            url: url,
            type: "POST",
            disableButton: true,
            buttonSelector: ".change-module-status",
            container: '.custom-modules-table',
            blockUI: true,
            data: {
                'id': module,
                'status': moduleStatus,
                '_method': 'PUT',
                '_token': '{{ csrf_token() }}'
            },
            error: function (response) {
                if (response.responseJSON) {
                    $('#custom-module-alert').html(response.responseJSON.message).removeClass('d-none');
                    $('#module-' + module).prop('checked', false);
                }
            }
        });
    });
</script>
