$(document).ready(function() {



	//When page loads...

	$(".bugs").hide(); //Hide Bug Tab

    $(".improvements").hide(); //Hide Improvements Tab

    

	//$("ul.tabs li:first").addClass("active"); //Activate first tab

	//$(".tab_content:first").show(); //Show first tab content



	//On Click Event

	$(document).on('click',"ul.tabs li",function() {

    

        var changes = $(this).parent().parent();



		changes.find("ul.tabs li").removeClass("active"); //Remove any "active" class

		$(this).addClass("active"); //Add "active" class to selected tab

		$(this).parent().parent().find("div").hide();

        //$("").hide(); //Hide all tab content



		var activeTab = $(this).find("a").attr("href").replace("#","."); //Find the href attribute value to identify the active tab + content

		//$(activeTab).show(); //Fade in the active ID content



        console.log("show "+ activeTab);

        activeTab = changes.find(activeTab);

        activeTab.show();

		return false;

	});

});