# AI service recommendations

**Flow:** `recommend.php` reads the car from MySQL, sends it to the Python service (`ai/app.py`), which asks the Google Gemini API and returns the answer.

**Model:** `gemini-3.5-flash-lite` by default (set `GEMINI_MODEL` to change it).

**Sent to Gemini:** make, model, age, total mileage, km and months since last service, driving style. No name, email or number plate.

**Output:** the reply must match a JSON schema: one of our four services, a priority (high, medium, low) and a short reason. Anything else is rejected.

**Limitations:** advice can be wrong or vary between runs and is not a mechanic's inspection. It needs internet and is subject to API quotas. A missing service date is estimated. Each car stores one "last service". Identical requests are cached until the service restarts.

**API key:** read from the `GEMINI_API_KEY` environment variable; never committed.
