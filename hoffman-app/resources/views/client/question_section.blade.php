<label class='mt-2 form-label'>Select Section( chose as many sections as you wish to test from)
<select id='selectbar' required name="section_id[]" class="my-picker w-100 ms " title="Select Section" multiple>
    @forelse($section as $key=>$value)
        <option value="{{$key}}">{{$value}}</option>

    @empty
        <option value=" ">No Section </option>
    @endforelse
</select>
<script>
    $('.my-picker').selectpicker();
</script>
