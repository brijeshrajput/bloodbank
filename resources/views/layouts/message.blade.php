<div class="row justify-content-center mb-3">
    @if ($msg = Session::get('msg'))
        <div class="col-5 alert alert alert-success alert-dismissible fade show card" id="message">
            <button type="button" class="close" data-dismiss="alert" title="close">&times;</button>
            {{ $msg }}
        </div>
    @endif
    @if ($error = Session::get('error'))
        <div class="col-5 alert error alert-danger alert-dismissible fade show card" id="message">
            <button type="button" class="close" data-dismiss="alert" title="close">&times;</button>
            {{ $error }}
        </div>
    @endif
    @if ($errors->any())
    <div class="alert error alert-danger alert-dismissible fade show card">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
</div>
<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<script>
$( document ).ready(function(){
	$('#message').fadeIn('slow', function(){
		$('#message').delay(5000).fadeOut(); 
	});
});
</script>