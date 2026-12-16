

    // GLOBAL SETTINGS

    var settings = new Array();



    $(document).ready(function()

    {

    

    

        // global variable type - possible values: "release" / "roadmap"

        

        var type = $(".tab_content").attr('id');

        

        if (type == "release") {

            settings['xmlContainer'] = type;

            settings['globalContainer'] = ".releaseContainer";

            settings['contentContainerPrefix'] = ".release";

            settings['path'] = "releasenotes/";

        } else {

            settings['xmlContainer'] = type;

            settings['globalContainer'] = ".roadmapContainer";

            settings['contentContainerPrefix'] = ".roadmap";

            settings['path'] = "roadmaps/";

        }

        

        // Internet Explorer 9 - Console.log workaround

        

        if (!window.console) (function() {



            var __console, Console;



            Console = function() {

                var check = setInterval(function() {

                    var f;

                    if (window.console && console.log && !console.__buffer) {

                        clearInterval(check);

                        f = (Function.prototype.bind) ? Function.prototype.bind.call(console.log, console) : console.log;

                        for (var i = 0; i < __console.__buffer.length; i++) f.apply(console, __console.__buffer[i]);

                    }

                }, 1000); 



                function log() {

                    this.__buffer.push(arguments);

                }



                this.log = log;

                this.error = log;

                this.warn = log;

                this.info = log;

                this.__buffer = [];

            };



            __console = window.console = new Console();

        })();

        

       	// OnClick Events Releasenotes ----------------------------

        $(document).on('click',".release a.display",function() { 

            $(this).parent().children(".changes").toggle(); 

            console.log("Toggle "+$(this).children(".version").children("h3").html());

            }

        );

		

        // Expand Releasenotes of every Version

        $(document).on('click',"a.expandAll",function() { 

            console.log("Expand all.");

            $(".changes").show(); 

            }

        );

        // Collapse Releasenotes of every Version

        $(document).on('click',"a.collapseAll",function() { 

            console.log("Collapse all.");

            $(".changes").hide(); 

            }

        );

        // Produkt Releasenotes anzeigen

        $(".product_chooser #submit").click(function() {

            var e = document.getElementById("productSelect");

            var value = e.options[e.selectedIndex].value;

            var text = e.options[e.selectedIndex].text;

            $("#productTitle").html(text);

            //$(".releaseContainer div[class*=\"release\"]").hide(); //Hide all tab content

            //$("#"+value).show();

        

        // OnClick Events Roadmap ----------------------------

        $(document).on('click',".roadmap a.display",function() { 

            $(this).parent().children(".changes").toggle(); 

            console.log("Toggle "+$(this).children(".version").children("h3").html());

            }

        );

            

            // Define Filepaths

            var root = settings['path'],

                date = new Date().getTime();

                fileXml = root+value+".xml?"+date,

                fileHtml = root+value+".html?"+date;

			

            loadXml(fileXml);

            if (settings['xmlContainer'] == "release") loadHtml(fileHtml);

            

            // show main controls (expand all, collapse all)

            $(".mainControl").show(); 

            

            // Add on Click Event Listener for Releases

            console.log("EventListeners added.");

        });

        

        // OnClick Events Roadmap ----------------------------

    });



    // HTML laden

    function loadHtml(file) {

	        $.get(file,

        function(data){

            $(settings['globalContainer']+"2").html(data);

            console.log("Loading HTML successful!");

        },"html");

        console.log("HTML of "+file+" ready.");

    }



    

     // XML laden

    function loadXml(file) {

        $(settings['globalContainer']).html("");

		    $.ajax({

            type: "GET",

			url: file,

            dataType: "xml",

            success: parseXml,

			error: console.log("an error occurred loading the xml")

        });

        console.log("XML File "+file+" parsed and ready!!!.");



    }

    

    // @type:   either "release" or "roadmap"

    function parseXml(xml) {

	console.log("start parse xml...");

        var xmlNode = $(xml).find(settings['xmlContainer']);

        $(xml).children().sort(function(a, b) { return a.tagName > b.tagName ? 1 : a.tagName < b.tagName ? -1 : 0; })

        

        xmlNode.sort(function(a, b){

            return (parseFloat($(a).attr('version')) > parseFloat($(b).attr('version')) ? -1 : parseFloat($(a).attr('version')) < parseFloat($(b).attr('version')) ? 1 : 0);

        });

        

        if (settings['xmlContainer'] === "release") parseRelease(xmlNode);

        if (settings['xmlContainer'] === "roadmap") parseRoadmap(xmlNode);

    }

    

    function parseRelease(xmlNode) {

	console.log("PARSE RELEASE NOTE...");

        var i = 0;

        xmlNode.each(function()

        {

            var targetDiv = "release"+i;

            var count = 0;  // count of items (bugs, features, improvements)

			var comment = "";

			if (typeof $(this).attr("comment") !== 'undefined' && $(this).attr("comment") !== false)

			{

				comment = "<span class=\"comment\"><h4>" + $(this).attr("comment") + "</h4></span>";

			}

			

            var releaseHTMLheader = "<div class=\"release\"><a href=\"#\" class=\"display\"><span class=\"version\"><h3>"+$(this).attr("version")+"</h3></span>" 

									+ comment + "</a><div class=\"changes\">";

            releaseHTMLheader += "<ul class=\"tabs\">";

            releaseHTMLheader += "<li class=\"active\"><a id=\"featuresH\" href=\"#features\">New Features</a></li>";

            releaseHTMLheader += "<li><a id=\"improvementsH\" href=\"#improvements\">Improvements</a></li>";

            releaseHTMLheader += "<li><a id=\"bugsH\" href=\"#bugs\">Bugs</a></li>";

            releaseHTMLheader += "</ul>";

            

            $(settings['globalContainer']).append("<div class=\""+targetDiv+"\">");

            //$("."+targetDiv).append("<div class=\"release\"><a href=\"#\" class=\"display\"><span class=\"version\"><h3>"+$(this).attr("version")+"</h3></span></a><div class=\"changes\">");

            $("."+targetDiv).append(releaseHTMLheader);

            

            

            // New Features

            $("."+targetDiv+" .changes").append("<div class=\"features\">");

            

            // get number of elements

            count = $(this).find("features").find("item").length;

            $("."+targetDiv+" #featuresH").append(" ("+ count +")");

            

            $(this).find("features").find("item").each(function()

            {

                $("."+targetDiv+" .features").append($(this).attr("id") +" "+$(this).text()+"</br>");

            });

            $("."+targetDiv).append("</div>");

            

            // Bug Fixes

            $("."+targetDiv+" .changes").append("<div class=\"bugs\">");

            

            // get number of elements

            count = $(this).find("bugs").find("item").length;

            $("."+targetDiv+" #bugsH").append(" ("+ count +")");

            

            $(this).find("bugs").find("item").each(function()

            {

                $("."+targetDiv+" .bugs").append($(this).attr("id") +" "+$(this).text()+"</br>");

            });

            $(settings['globalContainer']).append("</div>");





            // Improvements

            $("."+targetDiv+" .changes").append("<div class=\"improvements\">");

            // get number of elements

            count = $(this).find("improvements").find("item").length;

            $("."+targetDiv+" #improvementsH").append(" ("+ count +")");

            

            $(this).find("improvements").find("item").each(function()

            {

                $("."+targetDiv+" .improvements").append($(this).attr("id") +" "+$(this).text()+"</br>");

            });

            $("."+targetDiv).append("</div>");

            



            

            $(settings['globalContainer']).append("</div></div></div>");

            

            i++;

        });

    }

    

    function parseRoadmap(xmlNode) {

    var i = 0;

    xmlNode.each(function()

        {

            var targetDiv = settings['xmlContainer']+i;

            var count = 0;  // count of items (bugs, features, improvements)

            var releaseHTMLheader = "<div class=\"roadmap\"><a href=\"#\" class=\"display\"><span class=\"version\"><h3>"+$(this).attr("version")+" ("+$(this).attr("release")+")</h3></span></a><div class=\"changes\">";

            

            $(settings['globalContainer']).append("<div class=\""+targetDiv+"\">");

            //$("."+targetDiv).append("<div class=\"release\"><a href=\"#\" class=\"display\"><span class=\"version\"><h3>"+$(this).attr("version")+"</h3></span></a><div class=\"changes\">");

            $("."+targetDiv).append(releaseHTMLheader);

            

            

            $(this).find("item").each(function()

            {

                $("."+targetDiv+" .changes").append($(this).attr("id") +" "+$(this).text()+"</br>");

            });



            

            $(settings['globalContainer']).append("</div></div>");

            

            i++;

        });

    }