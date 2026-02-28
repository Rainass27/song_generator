
import sys
import urllib.parse


from textblob import TextBlob

if len(sys.argv) > 1:
    text = sys.argv[1]
else:
    text = input("How are you feeling? ")
analysis = TextBlob(text)
polarity = analysis.sentiment.polarity

if polarity > 0.3:
    mood = "happy music playlist"
elif polarity < -0.3:
    mood = "sad music playlist"
else:
    mood = "chill music playlist"

query = urllib.parse.quote(mood)
youtube_url = f"https://www.youtube.com/results?search_query={query}"

print(youtube_url)

