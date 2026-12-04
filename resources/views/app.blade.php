<!DOCTYPE html>
<html>
    <head>
        <title>Health Management System</title>
        <link rel='stylesheet' href='/healthManagementSystem/resources/css/styles.css'>
    </head>
    <body>
        <div class='root'>
            @if ($req !== 'login' && $req !== 'signup')
                @include("nav")
            @endif
            @include($req)
            
        </div>
        <br/><br/><br/><br/>
    </body>
</html>