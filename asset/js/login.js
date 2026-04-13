  $(document).ready(function(){

    $('div.Login_form').fadeOut(0,function(){

      $('div.Login_form').fadeIn();

      $('img.image').fadeOut(200,function(){
        $('img.image').css("box-shadow","0px 0px 5px white");
        $('img.image').fadeIn(400);
        $('h2.log').fadeOut(200, function(){
            $('h2.log').fadeIn(400);
            $('input.input_form').fadeOut(200, function(){
                $('input.input_form').fadeIn(400);
            });
        });

      });

    });

    $('input.btn').mouseenter(function(){
        $('input.btn').css({
            "boxShadow":"0px 0px 2px white",
            "fontWeight":"400",
            "fontSize":"18px",
        });
    });

    
    $('input.btn').mouseleave(function(){
        $('input.btn').css({
            "boxShadow":"none",
            "fontWeight":"normal",
            "fontSize":"16px",
        });
    });

    $('input.btn').click(function (){
        $('input.btn').css({
            "fontSize":"16px",
            "width":"120px",
            "height":"50px",
            'marginRight':'20px',
            'marginLeft':'20px',
            "boxShadow":"0px 0px 50px 5px white",

        });

        
    });

    $('a.btn').click(function (){
        $('a.btn').css({
            "width":"120px",
            "height":"50px",
            'marginRight':'20px',
            'marginLeft':'20px',
            "boxShadow":"0px 0px 50px 5px white",

        });
    });

   
    var x = document.getElementById('alerts');

    $(x).fadeIn(5000, function(){
        $('div.Login_form').css({
            'width':'450px',
            'height':'450px',
        });
        $('input.btn').css({
            "fontSize":"16px",
            "width":"120px",
            "height":"50px",
        });
        $('a.btn').css({
            "fontSize":"16px",
            "width":"120px",
            "height":"50px",
        });
        $('h4.p_login').css({
            'fontSize':'16px',
        });
        $(this).fadeOut(10000, function(){
            
            $('div.Login_form').css({
                'width':'500px',
                'height':'500px',
            });
            $('input.btn').css({
                "boxShadow":"none",
                "fontWeight":"normal",
                "fontSize":"16px",
                "width":"150px",
                "height":"50px",
            });
            $('a.btn').css({
                "boxShadow":"none",
                "fontWeight":"normal",
                "fontSize":"16px",
                "width":"150px",
                "height":"50px",
            });
            $('h4.p_login').css({
                'fontSize':'22px',
            });
            
        });
        
    });
   
});