/*
 * The page calls only OUR endpoints (relative URLs, so it works locally and live).
 * Text from the API is inserted with .text(), never as HTML.
 */
$(function () {
    function showError(xhr) {
        const answer = xhr.responseJSON;
        $("#result").addClass("d-none");
        $("#message").text(answer && answer.error ? answer.error : "Something went wrong. Please try again.").removeClass("d-none");
    }

    function formatDate(date) { // 2027-03-01 -> 01.03.2027
        return date.split("-").reverse().join(".");
    }

    function daysText(days) {
        if (days === 0) return "Today!";
        return days === 1 ? "Tomorrow" : "In " + days + " days";
    }

    function render(data) {
        if (data.next) {
            $("#next-holiday").text(data.next.local_name + " (" + data.next.name + ")");
            $("#next-days").text(formatDate(data.next.date) + ", " + data.next.weekday + " · " + daysText(data.next.days_left));
        } else {
            $("#next-holiday").text("No more holidays in " + data.year);
            $("#next-days").text("");
        }
        $("#summary").text(data.country.name + " has " + data.total + " public holidays in " + data.year
            + ", " + data.on_weekend + " of them on a weekend.");

        $("#holiday-rows").empty().append(data.holidays.map(function (holiday) {
            const name = $("<td>").text(holiday.local_name).append($("<div>").addClass("small text-secondary").text(holiday.name));
            if (!holiday.whole_country) {
                name.append($("<span>").addClass("badge text-bg-secondary").text("not in the whole country"));
            }
            return $("<tr>").append($("<td>").text(formatDate(holiday.date)), $("<td>").text(holiday.weekday), name);
        }));
        $("#result").removeClass("d-none");
    }

    function load() {
        const button = $("#holiday-form button").prop("disabled", true);
        $("#message").addClass("d-none");
        $.ajax({ url: "api/holidays.php", data: $("#holiday-form").serialize(), dataType: "json" })
            .done(render)
            .fail(showError)
            .always(function () { button.prop("disabled", false); });
    }

    $("#holiday-form").on("submit", function (event) {
        event.preventDefault();
        load();
    });

    $.ajax({ url: "api/countries.php", dataType: "json" }).done(function (options) {
        $.each(options.countries, function (code, name) {
            $("#country").append($("<option>").val(code).text(name));
        });
        for (let year = options.min_year; year <= options.max_year; year++) {
            $("#year").append($("<option>").val(year).text(year));
        }
        $("#year").val(options.current_year);
        load();
    }).fail(showError);
});
