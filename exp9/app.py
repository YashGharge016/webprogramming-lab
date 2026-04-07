from flask import Flask, render_template, request, redirect
import sqlite3

app = Flask(__name__)

# Initialize database
def init_db():
    conn = sqlite3.connect('database.db')
    conn.execute('''
        CREATE TABLE IF NOT EXISTS profile (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT,
            skill TEXT,
            hobby TEXT,
            goal TEXT,
            language TEXT,
            strength TEXT,
            experience TEXT
        )
    ''')
    conn.close()

init_db()

# Home
@app.route('/')
def home():
    return render_template("index.html")

# Submit
@app.route('/submit', methods=['POST'])
def submit():
    data = (
        request.form['name'],
        request.form['skill'],
        request.form['hobby'],
        request.form['goal'],
        request.form['language'],
        request.form['strength'],
        request.form['experience']
    )

    conn = sqlite3.connect('database.db')
    conn.execute("INSERT INTO profile (name, skill, hobby, goal, language, strength, experience) VALUES (?, ?, ?, ?, ?, ?, ?)", data)
    conn.commit()
    conn.close()

    return redirect('/view')

# View + Count + Search
@app.route('/view')
def view():
    search = request.args.get('search')

    conn = sqlite3.connect('database.db')

    if search:
        data = conn.execute("SELECT * FROM profile WHERE name LIKE ?", ('%' + search + '%',)).fetchall()
    else:
        data = conn.execute("SELECT * FROM profile").fetchall()

    count = conn.execute("SELECT COUNT(*) FROM profile").fetchone()[0]

    conn.close()
    return render_template("view.html", data=data, count=count)

# Delete
@app.route('/delete/<int:id>')
def delete(id):
    conn = sqlite3.connect('database.db')
    conn.execute("DELETE FROM profile WHERE id=?", (id,))
    conn.commit()
    conn.close()
    return redirect('/view')

# Update form
@app.route('/edit/<int:id>')
def edit(id):
    conn = sqlite3.connect('database.db')
    data = conn.execute("SELECT * FROM profile WHERE id=?", (id,)).fetchone()
    conn.close()
    return render_template("edit.html", row=data)

# Update submit
@app.route('/update/<int:id>', methods=['POST'])
def update(id):
    data = (
        request.form['name'],
        request.form['skill'],
        request.form['hobby'],
        request.form['goal'],
        request.form['language'],
        request.form['strength'],
        request.form['experience'],
        id
    )

    conn = sqlite3.connect('database.db')
    conn.execute("""
        UPDATE profile
        SET name=?, skill=?, hobby=?, goal=?, language=?, strength=?, experience=?
        WHERE id=?
    """, data)
    conn.commit()
    conn.close()

    return redirect('/view')

if __name__ == '__main__':
    app.run(debug=True)