jQuery(document).ready(function () {
  // jQuery(".dropdown").hover(
  //   function () {
  //     jQuery(this).addClass("show");
  //     var menu_level_0 = jQuery(this).find(".dropdown-menu");
  //     menu_level_0.addClass("show");
  //     menu_level_0.css("left", "0");
  //     //   jQuery(this).find(".dropdown-menu").css();
  //   },
  //   function () {
  //     jQuery(this).removeClass("show");
  //     jQuery(this).find(".dropdown-menu").removeClass("show");
  //   }
  // );

  jQuery(".collapsed-menu").hover(
    function () {
      console.log("OSO HOVER");
      // jQuery(this).addClass("show");
      var menu_level_0 = jQuery(this).find(".collapse-menu");
      console.log("MENU collapse-menu", menu_level_0);
      menu_level_0.addClass("show");
      //   jQuery(this).find(".dropdown-menu").css();
    },
    function () {
      console.log("OSO NO HOVER");
      // jQuery(this).removeClass("show");
      // jQuery(this).find(".collapse-menu").removeClass("show");
    }
  );

  jQuery(".texto-nivel-1").on("click", function () {
    var iconoElemento = jQuery(this).find(".bi-chevron-up");
    if (iconoElemento.length > 0) {
      iconoElemento.to;
      iconoElemento.removeClass("bi-chevron-up");
      iconoElemento.addClass("bi-chevron-down");
    } else {
      iconoElemento = jQuery(this).find(".bi-chevron-down");
      iconoElemento.removeClass("bi-chevron-down");
      iconoElemento.addClass("bi-chevron-up");
    }

    //   jQuery(this).find(".dropdown-menu").css();
  });
});
