\# USM Theme - Tema WordPress pentru laborator



\## 1. Instrucțiuni pentru rularea proiectului

1\. Asigură-te că ai instalat WordPress și un server local (ex. XAMPP).  

2\. Copiază folderul `usm-theme` în `wp-content/themes/`.  

3\. Activează tema din \*\*WordPress Dashboard → Aspect → Teme\*\*.  

4\. Creează câteva postări și pagini pentru testare.  

5\. Verifică că sidebar-ul este afișat în stânga, footer-ul lipit jos și postările afișează corect conținutul și comentariile.



---



\## 2. Descrierea lucrării de laborator

Scopul laboratorului a fost realizarea unei teme WordPress funcționale, cu structură modulară și stilizare de bază. Tema include afișarea ultimelor 5 postări pe pagina principală, postări individuale, pagini statice, comentarii și sidebar. De asemenea, tema a fost documentată și încărcată într-un repository GitHub pentru controlul versiunilor.



---



\## 3. Documentație succintă pentru temă

\- \*\*Fișiere obligatorii\*\*: `style.css`, `index.php`  

\- \*\*Șabloane\*\*:

&nbsp; - `index.php` – afișează lista postărilor  

&nbsp; - `single.php` – afișează postări individuale  

&nbsp; - `page.php` – afișează pagini statice  

&nbsp; - `sidebar.php` – bara laterală  

&nbsp; - `header.php`, `footer.php` – părți comune ale temei  

&nbsp; - `comments.php` – afișarea comentariilor  

\- \*\*Functions.php\*\* – încarcă stilurile și gestionează funcționalități suplimentare  



\*\*Structura paginii\*\*: header → sidebar stânga → main (postări) → footer lipit jos  



---



\## 4. Exemple de utilizare a temei

\- Pe pagina principală se afișează ultimele 5 postări cu titlu, dată și excerpt.  

\- Fiecare titlu de postare este clickabil și duce la `single.php`.  

\- Comentariile pot fi adăugate în paginile postărilor individuale.  

\- Pagini statice afișate prin `page.php`.  

\- Sidebar-ul conține link-uri sau widget-uri, afișat în stânga.  



---



\## 5. Răspunsuri la întrebările de control



\*\*1. Fișiere obligatorii pentru orice temă WordPress:\*\*  

`style.css` și `index.php`.  



\*\*2. Cum se includ părțile comune ale șabloanelor:\*\*  

Prin funcțiile WordPress: `get\_header()`, `get\_footer()`, `get\_sidebar()`.  



\*\*3. Diferența dintre `index.php`, `single.php` și `page.php`:\*\*  

\- `index.php` – șablon principal/fallback  

\- `single.php` – postări individuale  

\- `page.php` – pagini statice  



\*\*4. Rolul fișierului `functions.php`:\*\*  

Permite adăugarea funcționalităților personalizate ale temei, cum ar fi încărcarea stilurilor și scripturilor, înregistrarea meniurilor și widget-urilor.



---



\## 6. Concluzii

În urma realizării temei WordPress, am înțeles structura de bază a temelor și rolul fișierelor obligatorii. Laboratorul a oferit ocazia de a exersa modularizarea șabloanelor și utilizarea `functions.php` pentru funcționalități suplimentare. De asemenea, am aplicat bucla WordPress pentru afișarea postărilor și am realizat stilizarea temei cu sidebar stânga și footer lipit jos. Experiența a inclus și gestionarea repository-ului GitHub și documentarea proiectului prin README.md, asigurând controlul versiunilor și disponibilitatea temei online.



---



\## 7. Lista surselor utilizate

1\. \[WordPress Developer Handbook – Theme Development](https://developer.wordpress.org/themes/)  

2\. \[WordPress Codex – Theme Development](https://codex.wordpress.org/Theme\_Development)  

3\. \[WPBeginner – How to Create a WordPress Theme](https://www.wpbeginner.com/wp-themes/how-to-create-a-wordpress-theme/)  

4\. \[CSS-Tricks – A Complete Guide to Flexbox](https://css-tricks.com/snippets/css/a-guide-to-flexbox/)  

5\. \[MDN Web Docs – HTML \& CSS](https://developer.mozilla.org/en-US/docs/Web)  

6\. \[GitHub Docs – Git Basics](https://docs.github.com/en/get-started/using-git)  



---



\## 8. Alte aspecte importante

\- Imagine de previzualizare: `screenshot.png` (1200x900 px).  

\- Tema este pregătită pentru laborator și poate fi folosită ca bază pentru alte proiecte WordPress.  

