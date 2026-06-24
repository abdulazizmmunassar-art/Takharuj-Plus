<!-- {!! Form::open(['route' => ['projects.destroy', $id], 'method' => 'delete']) !!}
<div class='btn-group'>
    <a href="{{ route('projects.show', $id) }}" class='btn btn-default btn-xs'>
        <i class="fa fa-eye"></i>
    </a> -->

    
   
    <?php
    if( $status==0){
      ?>  
        @can('projects.edit')
  <a href="{{ route('projects.edit', $id) }}" class='btn btn-default btn-xs'>
        <i class="fa fa-edit"></i>
    </a>

  @endcan
 
   
    <?php } ?>

        

    <!-- {!! Form::button('<i class="fa fa-trash"></i>', [
        'type' => 'submit',
        'class' => 'btn btn-danger btn-xs',
        'onclick' => "return confirm('Are you sure?')"

    ]) !!}
</div>
{!! Form::close() !!} -->
