<h2> Update states </h2>
<form action='{{route("updatestates")}}' enctype="multipart/form-data" method="post">
    {{csrf_field()}}
    <input type="file" name="file">
    <button type="submit">submit</button>
</form>
<h2> Import Register users </h2>
<form action='{{route("importusers")}}' enctype="multipart/form-data" method="post">
    {{csrf_field()}}
    <input type="file" name="file">
    <button type="submit">submit</button>
</form>
<h2> Import Userbalances </h2>
<form action='{{route("importuserbalances")}}' enctype="multipart/form-data" method="post">
    {{csrf_field()}}
    <input type="file" name="file">
    <button type="submit">submit</button>
</form>
<h2> Import Pan Card </h2>
<form action='{{route("importpancard")}}' enctype="multipart/form-data" method="post">
    {{csrf_field()}}
    <input type="file" name="file">
    <button type="submit">submit</button>
</form>
<h2> Import Bank </h2>
<form action='{{route("importbank")}}' enctype="multipart/form-data" method="post">
    {{csrf_field()}}
    <input type="file" name="file">
    <button type="submit">submit</button>
</form>
<h2> Import Withdraw </h2>
<form action='{{route("importwithdraw")}}' enctype="multipart/form-data" method="post">
    {{csrf_field()}}
    <input type="file" name="file">
    <button type="submit">submit</button>
</form>