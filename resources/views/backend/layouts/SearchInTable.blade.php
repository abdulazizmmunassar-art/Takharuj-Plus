    <div class="card">

         <div class="card-body pt-2 pb-2">
            <div class="row">
              <div class="col-md-8">

                 <fieldset>
                    <div class="input-group">
                       <div class="input-group-append" id="button-addon2">
                            <button class="btn btn-primary" type="button">{!! __("lang.search_in_all_table") !!}</button>
                        </div>
                        <input type="text" class="form-control" placeholder="{!! __("lang.search") !!} ...." autocomplete="off" aria-describedby="button-addon2" name="search_input">

                    </div>
                </fieldset>


              </div>



            </div>

           </div>
</div>
@push('scripts')

<script type="text/javascript">
 const oTable = $('#dataTableBuilder');
 oTable.on('preXhr.dt', function (e, settings, d) {

                d.search_input = $("input[name='search_input']").val()

      });
  $("input[name='search_input']").on('keyup', function(e) {
window.LaravelDataTables["dataTableBuilder"].ajax.reload();
        e.preventDefault();
  });

</script>
@endpush

