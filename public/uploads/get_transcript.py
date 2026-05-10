import json
from youtube_transcript_api import YouTubeTranscriptApi

def get_transcript(video_id):
    try:
        srt = YouTubeTranscriptApi.get_transcript(video_id)
        # Convert the transcript data to a JSON string and print it
        print(json.dumps(srt))
    except Exception as e:
        # Convert the error message to JSON format and print it
        print(json.dumps({"Error": str(e)}))

if __name__ == "__main__":
    import sys
    video_id = sys.argv[1]
    get_transcript(video_id)
