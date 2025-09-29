<!DOCTYPE html>
<head>
<meta charset="UTF-8">
<title>Python Snippet Library - Mit Suche</title>
<link rel="stylesheet" href="css/style.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="js/script.js"></script>
</head>
<body>

<canvas id="matrixCanvas"></canvas>

<h1>🐍 Python Snippet Library</h1>
<p>Suche nach Funktionen, Modulen oder Begriffen und kopiere Code direkt!</p>


<div id="categories">
    <button class="category-btn" data-category="all">Alle</button>
    <button class="category-btn" data-category="basics">Basics</button>
    <button class="category-btn" data-category="files">Dateien & Daten</button>
    <button class="category-btn" data-category="data">Datenanalyse</button>
    <button class="category-btn" data-category="network">Netzwerk</button>
    <button class="category-btn" data-category="oop">OOP / Async</button>
    <button class="category-btn" data-category="utilities">Utilities</button>
    <button class="category-btn" data-category="testing">Testing</button>
    <button class="category-btn" data-category="cli">CLI / Automation</button>
</div>

<div id="search-bar">
    <input type="text" id="search-input" placeholder="Suche nach Snippet...">
    <button id="search-btn">🔍 Suchen</button>
    <button id="clear-btn">✖️ Löschen</button>
</div>
<!-- NEUE MODERNE SNIPPETS -->
<div class="snippet" data-category="basics">
<h2>💎 F-Strings & Formatierung</h2>
<pre><code>name = "Alice"
age = 30
print(f"Hallo {name}, du bist {age} Jahre alt!")
# Mit Formatierung:
pi = 3.14159
print(f"Pi: {pi:.2f}")
print(f"Hex: {255:x}, Binary: {255:b}")</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="basics">
<h2>🎯 Type Hints</h2>
<pre><code>from typing import List, Dict, Optional

def process_names(names: List[str]) -> Dict[str, int]:
    return {name: len(name) for name in names}

def get_user(user_id: int) -> Optional[Dict[str, str]]:
    if user_id > 0:
        return {"name": "Alice", "email": "alice@example.com"}
    return None</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="basics">
<h2>📋 List & Dict Comprehensions</h2>
<pre><code># List Comprehension
squares = [x**2 for x in range(10) if x % 2 == 0]
# Dict Comprehension
word_lengths = {word: len(word) for word in ["python", "java", "go"]}
# Set Comprehension
unique_chars = {char.lower() for char in "Hello World"}</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="basics">
<h2>⚠️ Exception Handling</h2>
<pre><code>try:
    result = 10 / int(input("Enter number: "))
    print(f"Result: {result}")
except ValueError:
    print("Invalid number entered")
except ZeroDivisionError:
    print("Cannot divide by zero")
except Exception as e:
    print(f"Unexpected error: {e}")
finally:
    print("Cleanup code here")</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="oop">
<h2>📦 Dataclasses</h2>
<pre><code>from dataclasses import dataclass
from typing import Optional

@dataclass
class Person:
    name: str
    age: int
    email: Optional[str] = None
    
    def is_adult(self) -> bool:
        return self.age >= 18

p = Person("Alice", 30, "alice@example.com")
print(p.is_adult())</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="utilities">
<h2>🐍 Virtual Environment</h2>
<pre><code># Terminal Kommandos:
# python -m venv myenv
# myenv\Scripts\activate  # Windows
# source myenv/bin/activate  # Linux/Mac

# Im Code prüfen:
import sys
if hasattr(sys, 'real_prefix') or sys.base_prefix != sys.prefix:
    print("In virtual environment")
else:
    print("Not in virtual environment")</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="files">
<h2>🔒 Sichere Datei-Operationen</h2>
<pre><code>from pathlib import Path
import shutil
import tempfile

# Sicher in temporäre Datei schreiben
with tempfile.NamedTemporaryFile(mode='w', delete=False, suffix='.txt') as f:
    f.write("Temporary content")
    temp_path = Path(f.name)

# Backup erstellen
original = Path("important.txt")
if original.exists():
    shutil.copy2(original, original.with_suffix('.bak'))</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="data">
<h2>📊 Pandas mit Type Hints</h2>
<pre><code>import pandas as pd
from typing import List

def analyze_data(df: pd.DataFrame, columns: List[str]) -> pd.DataFrame:
    """Analyze specific columns of a DataFrame."""
    return df[columns].describe()

# Modern DataFrame creation with explicit dtypes
df = pd.DataFrame({
    "name": ["Alice", "Bob", "Charlie"],
    "age": [30, 25, 35],
    "salary": [50000.0, 45000.0, 60000.0]
}).astype({"name": "string", "age": "int64", "salary": "float64"})</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="network">
<h2>🔒 Requests mit Session & Timeout</h2>
<pre><code>import requests
from requests.adapters import HTTPAdapter
from urllib3.util.retry import Retry

# Session mit Retry-Strategie
session = requests.Session()
retry_strategy = Retry(
    total=3,
    backoff_factor=1,
    status_forcelist=[429, 500, 502, 503, 504]
)
session.mount("https://", HTTPAdapter(max_retries=retry_strategy))

try:
    response = session.get("https://api.github.com/user", timeout=10)
    response.raise_for_status()
    print(response.json())
except requests.exceptions.RequestException as e:
    print(f"Request failed: {e}")</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<!-- BASICS -->
<div class="snippet" data-category="basics">
<h2>📦 Logging Setup</h2>
<pre><code>import logging
logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)
logger.info("Programm gestartet")</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="basics">
<h2>⚙️ Argument Parsing</h2>
<pre><code>import argparse
parser = argparse.ArgumentParser(description="Mein Programm")
parser.add_argument("--input", help="Pfad zu Datei")
parser.add_argument("--verbose", action="store_true", help="Mehr Ausgabe")
args = parser.parse_args()</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="basics">
<h2>🔹 Bedingungen & Schleifen</h2>
<pre><code>x = 10
if x > 5:
    print("Größer als 5")
for i in range(5):
    print(i)</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="basics">
<h2>🔹 Variablen & Listen</h2>
<pre><code>my_list = [1, 2, 3, 4]
my_dict = {"a": 1, "b": 2}
for key, val in my_dict.items():
    print(f"{key}: {val}")</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<!-- FILES & DATEN -->
<div class="snippet" data-category="files">
<h2>📂 Datei lesen & schreiben</h2>
<pre><code>from pathlib import Path
path = Path("example.txt")
if path.exists():
    content = path.read_text()
path.write_text("Neue Inhalte")</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="files">
<h2>🗄 JSON lesen & schreiben</h2>
<pre><code>import json
from pathlib import Path
data = {"name":"Alice"}
Path("data.json").write_text(json.dumps(data, indent=2))
content = json.loads(Path("data.json").read_text())</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="files">
<h2>📊 CSV lesen & schreiben</h2>
<pre><code>import csv
with open("data.csv", "w", newline="", encoding="utf-8") as f:
    writer = csv.writer(f)
    writer.writerow(["Name","Alter"])
    writer.writerow(["Alice",30])
with open("data.csv", encoding="utf-8") as f:
    reader = csv.reader(f)
    for row in reader:
        print(row)</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="files">
<h2>🗄 SQLite Basics</h2>
<pre><code>import sqlite3
conn = sqlite3.connect("example.db")
cur = conn.cursor()
cur.execute("CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY, name TEXT)")
cur.execute("INSERT INTO users (name) VALUES (?)", ("Alice",))
conn.commit()
cur.execute("SELECT * FROM users")
print(cur.fetchall())
conn.close()</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<!-- ===================== DATENANALYSE ===================== -->
<div class="snippet" data-category="data">
<h2>🔍 NumPy Basics</h2>
<pre><code>import numpy as np
arr = np.array([1,2,3,4])
print("Mean:", arr.mean())
print("Sum:", arr.sum())
print("Max:", arr.max())
matrix = np.zeros((3,3))
print(matrix)</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="data">
<h2>📊 Pandas DataFrame erstellen</h2>
<pre><code>import pandas as pd
df = pd.DataFrame({
    "Name": ["Alice", "Bob", "Charlie"],
    "Alter": [30, 25, 35]
})
print(df)
df.to_csv("output.csv", index=False)
df.to_excel("output.xlsx", index=False)</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="data">
<h2>📈 Matplotlib Plot</h2>
<pre><code>import matplotlib.pyplot as plt

x = [1,2,3,4]
y = [10,20,25,30]
plt.plot(x, y, marker='o')
plt.title("Mein Plot")
plt.xlabel("X-Achse")
plt.ylabel("Y-Achse")
plt.show()</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="data">
<h2>📊 Seaborn Plot</h2>
<pre><code>import seaborn as sns
import pandas as pd

df = pd.DataFrame({"Name":["Alice","Bob","Charlie"],"Alter":[30,25,35]})
sns.barplot(x="Name", y="Alter", data=df)
sns.despine()
plt.show()</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<!-- ===================== NETZWERK ===================== -->
<div class="snippet" data-category="network">
<h2>🌐 HTTP GET Request</h2>
<pre><code>import requests
url = "https://httpbin.org/get"
response = requests.get(url)
if response.ok:
    print(response.json())</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="network">
<h2>🌐 HTTP POST Request</h2>
<pre><code>import requests
url = "https://httpbin.org/post"
data = {"name": "Alice"}
response = requests.post(url, json=data)
if response.ok:
    print(response.json())</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="network">
<h2>🌐 Request mit Header</h2>
<pre><code>import requests
headers = {"Authorization": "Bearer TOKEN123"}
response = requests.get("https://httpbin.org/headers", headers=headers)
print(response.json())</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="network">
<h2>🌐 JSON von API parsen</h2>
<pre><code>import requests
url = "https://api.coindesk.com/v1/bpi/currentprice.json"
r = requests.get(url)
data = r.json()
print("Bitcoin Preis USD:", data["bpi"]["USD"]["rate"])</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<!-- ===================== OOP / ASYNC ===================== -->
<div class="snippet" data-category="oop">
<h2>🏷 Klassen / OOP</h2>
<pre><code>class Person:
    def __init__(self, name, age):
        self.name = name
        self.age = age

    def greet(self):
        print(f"Hallo, ich bin {self.name} und {self.age} Jahre alt.")

p = Person("Alice", 30)
p.greet()</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="oop">
<h2>🏷 Vererbung</h2>
<pre><code>class Animal:
    def speak(self):
        print("Tierlaut")

class Dog(Animal):
    def speak(self):
        print("Wuff")

d = Dog()
d.speak()</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="oop">
<h2>⚡ Async / Await</h2>
<pre><code>import asyncio

async def say_hello():
    await asyncio.sleep(1)
    print("Hallo async")

asyncio.run(say_hello())</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="oop">
<h2>🗂 Kontextmanager</h2>
<pre><code>with open("file.txt", "r", encoding="utf-8") as f:
    content = f.read()
print(content)</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<!-- ===================== UTILITIES ===================== -->
<div class="snippet" data-category="utilities">
<h2>🎲 Zufall</h2>
<pre><code>import random
print(random.randint(1,6))
print(random.choice(["rot","blau","grün"]))
lst = [1,2,3,4]
random.shuffle(lst)
print(lst)</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="utilities">
<h2>⏰ Datum & Zeit</h2>
<pre><code>from datetime import datetime, timedelta
now = datetime.now()
print("Jetzt:", now)
future = now + timedelta(days=7)
print("In 7 Tagen:", future)</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="utilities">
<h2>🔍 Regex</h2>
<pre><code>import re
text = "Meine Nummer: 123-456-7890"
match = re.search(r"\d{3}-\d{3}-\d{4}", text)
if match:
    print(match.group())</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="utilities">
<h2>🌱 Environment Variables</h2>
<pre><code>import os
api_key = os.getenv("API_KEY", "DefaultKey")
print(api_key)</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<!-- ===================== TESTING ===================== -->
<div class="snippet" data-category="testing">
<h2>🧪 Pytest</h2>
<pre><code>def add(a,b):
    return a+b

def test_add():
    assert add(2,3) == 5</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="testing">
<h2>🧪 Unit Test mit assert</h2>
<pre><code>def multiply(a,b):
    return a*b

assert multiply(3,4) == 12</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<!-- ===================== CLI / AUTOMATION ===================== -->
<div class="snippet" data-category="cli">
<h2>⚙️ Argparse CLI</h2>
<pre><code>import argparse
parser = argparse.ArgumentParser(description="Mein Script")
parser.add_argument("--input", help="Dateipfad")
parser.add_argument("--verbose", action="store_true")
args = parser.parse_args()
print(args.input, args.verbose)</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>

<div class="snippet" data-category="cli">
<h2>⚙️ JSON Config laden</h2>
<pre><code>import json
try:
    with open("config.json", encoding="utf-8") as f:
        config = json.load(f)
    print(config["api_key"])
except FileNotFoundError:
    print("Config file not found")
except KeyError:
    print("api_key not found in config")</code></pre>
<button class="copy-btn" onclick="copyCode(this)">Copy</button>
</div>




<script>
  const canvas = document.getElementById('matrixCanvas');
  const ctx = canvas.getContext('2d');

  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;

  const letters = 'アァイィウヴエェオカガキギクグケゲコゴサザシジスズセゼソゾタダチッヂヅテデトドナニヌネノハバパヒビピフブプヘベペホボポマミムメモヤユヨラリルレロワヲンABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
  const fontSize = 14;
  const columns = canvas.width / fontSize;
  const drops = Array(Math.floor(columns)).fill(1);

  function drawMatrix() {
    ctx.fillStyle = 'rgba(0, 0, 0, 0.05)';
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    ctx.fillStyle = '#0080ffff';
    ctx.font = fontSize + 'px Courier New';

    for (let i = 0; i < drops.length; i++) {
      const text = letters.charAt(Math.floor(Math.random() * letters.length));
      ctx.fillText(text, i * fontSize, drops[i] * fontSize);

      if (drops[i] * fontSize > canvas.height && Math.random() > 0.975) {
        drops[i] = 0;
      }

      drops[i]++;
    }
  }

  setInterval(drawMatrix, 50);

  window.addEventListener('resize', () => {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
  });
</script>

</body>

</html>