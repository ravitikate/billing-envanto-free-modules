@if ($universalBundle)
    <div class="card border mb-4">
        <div class="card-body bg-white border-0 pt-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <span class="h5 mb-0">{{ $universalBundle->getName() }}</span>
                    @if (file_exists($universalBundle->getPath() . '/version.txt'))
                        @include('custom-modules.sections.version', ['module' => $universalBundle])
                    @endif
                </div>
                @if (!config(strtolower($universalBundle) . '.name'))
                    <div class="col-md-4 d-flex justify-content-end">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input change-module-status"
                                   id="module-{{ $universalBundle }}"
                                   data-module-name="{{ $universalBundle }}"
                                   @checked(in_array($universalBundle, $vertscendPlugins))>
                            <label class="custom-control-label cursor-pointer"
                                   for="module-{{ $universalBundle }}"></label>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endif
