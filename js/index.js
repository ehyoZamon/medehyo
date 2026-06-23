window.onload=function(){
    $(".sub_search_container .search_icon").on("click",function(){
        $(this).hide();
        $(".sub_search_container .subscribe_wrap").hide();
        $(".sub_search_container .close_icon").show();
        $(".sub_search_container .search_form").show();
    });
    
    $(".sub_search_container .close_icon").on("click",function()
    {
        $(this).hide();
        $(".sub_search_container .search_form").hide();
        $(".sub_search_container .subscribe_wrap").show();
        $(".sub_search_container .search_icon").show();
    });
    
    $(".t_menu .menu_icon, .t_nav_menu_icons .search_icon").on("click",function(){
        $(".t_menu .menu_icon").hide();
        $(".t_menu .close_icon").show();
        $(".t_menu_list").show(); 
    });
    
    $(".t_menu .close_icon, .t_menu_list").on("click",function(){
        $(".t_menu .close_icon").hide();
        $(".t_menu_list").hide();
        $(".t_menu .menu_icon").show();
    });
    
    $(".t_menu_list_wrap").on("click",function(e){
        e.stopPropagation();
    });
    
    $(".quit_subscription_form").on("click",function(){
        $(".subscription_form").css("display","none");
    });
    
    $(".t_subscribe_wrap, .subscribe_wrap").on("click",function(){
        $(".subscription_form").css("display","flex"); 
    });
    
    $("#subs_button").on("click",function(){
       $.ajax({
        		url: "/pages/subscribe.php",
        		type: "POST",
        		data: {
        		    "email": $(".subs_email").val(),
        		},
        		dataType: "json",
        		success: function(data){
        		    console.log(data);
        		}
        });
        
        $(".subscription_form").css("display","none");
        alert("Шумо ба бюллетени Ehyo бомуваффақият обуна шудед");
    });
    
    $("#subscribe_button").on("click",function(){
        $.ajax({
        		url: "/pages/subscribe.php",
        		type: "POST",
        		data: {
        		    "email": $(".subscribe_email").val(),
        		},
        		dataType: "json",
        		success: function(data){
        		    console.log(data);
                    alert("Шумо ба бюллетени Ehyo бомуваффақият обуна шудед");
        		} 
        });
    });
    
    // Keep track of the last scroll position
    let lastScrollTop = 0;
    
    window.addEventListener('scroll', function() {
      const currentScrollTop = window.pageYOffset || document.documentElement.scrollTop;
    
      if (currentScrollTop > lastScrollTop && currentScrollTop > 100 /* Hide after scrolling down a bit */) {
        document.getElementsByClassName("nav")[0].style.top = '-100px'; // Adjust '-100px' based on your header height
      } else {
        document.getElementsByClassName("nav")[0].style.top = '0';
      }
    
      lastScrollTop = currentScrollTop; 
    });

}