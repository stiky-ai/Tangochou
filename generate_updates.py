import csv

with open('myVic.csv', encoding='utf-8') as f, open('update_vocabulary.sql', 'w', encoding='utf-8') as out:
    reader = csv.DictReader(f)
    for row in reader:
        mot = row['Mot'].replace("'", "''")
        ps_jp = row['Phrase simple JP'].replace("'", "''")
        ps_fu = row['Phrase simple furigana'].replace("'", "''")
        ps_fr = row['Phrase simple FR'].replace("'", "''")
        pc_jp = row['Phrase complexe JP'].replace("'", "''")
        pc_fu = row['Phrase complexe furigana'].replace("'", "''")
        pc_fr = row['Phrase complexe FR'].replace("'", "''")
        sql = f"""UPDATE Vocabulary SET
  phrase_simple_jp = '{ps_jp}',
  phrase_simple_furigana = '{ps_fu}',
  phrase_simple_fr = '{ps_fr}',
  phrase_complexe_jp = '{pc_jp}',
  phrase_complexe_furigana = '{pc_fu}',
  phrase_complexe_fr = '{pc_fr}'
WHERE word = '{mot}';
"""
        out.write(sql)

print("Fichier update_vocabulary.sql généré.")
