{!! Form::open(['route' => ['application_join.destroy', $id], 'method' => 'delete']) !!}
<div class='btn-group'>
    <!-- <a href="{{ route('application_join.show', $id) }}" class='btn btn-default btn-xs'>
        <i class="fa fa-eye"></i>
    </a> -->
    <?php
     $student=App\Models\students::where('users_id', auth()->user()->id)->first();
    if($student->team_leader == 0 && $status==0){
      ?>  
      <a href="{{ route('application_join.edit', $id) }}" class='btn btn-default btn-xs'>
        <i class="fa fa-edit"></i>
    </a>
    <?php } ?>
    
    <!-- {!! Form::button('<i class="fa fa-trash"></i>', [
        'type' => 'submit',
        'class' => 'btn btn-danger btn-xs',
        'onclick' => "return confirm('Are you sure?')"

    ]) !!} -->
</div>
{!! Form::close() !!}
