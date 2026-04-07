function validateForm() {
    let form = document.forms["myForm"];

    let name = form["name"].value.trim();
    let skill = form["skill"].value.trim();
    let hobby = form["hobby"].value.trim();
    let goal = form["goal"].value.trim();
    let language = form["language"].value.trim();
    let strength = form["strength"].value.trim();
    let experience = form["experience"].value.trim();

    if (name === "") {
        alert("Name is required!");
        return false;
    }

    if (skill === "") {
        alert("Skill is required!");
        return false;
    }

    if (hobby === "") {
        alert("Hobby is required!");
        return false;
    }

    if (goal === "") {
        alert("Goal is required!");
        return false;
    }

    if (language === "") {
        alert("Favorite Programming Language is required!");
        return false;
    }

    if (strength === "") {
        alert("Strength is required!");
        return false;
    }

    if (experience === "") {
        alert("Experience Level is required!");
        return false;
    }

    return true;
}