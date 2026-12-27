"""The legacy scheme for putting Greek dictionary forms into URLs.

Paradigm links look like ``sphinx.php?paradigm=-n!ym-z!zp_9``.  The scheme maps
each UTF-8 byte of the word to a printable ASCII character, so the links never
needed percent-escaping.  It is kept unchanged so existing links and bookmarks
keep working.
"""


def encode_greek(word: str) -> str:
    out = bytearray()
    for j in word.encode("utf-8"):
        if j < 138:
            j -= 80
        elif j < 164:
            j -= 73
        elif j < 190:
            j -= 67
        elif j < 192:
            j -= 150
        elif j == 206:
            j = 45
        elif j == 207:
            j = 95
        elif j == 225:
            j = 33
        out.append(j % 256)
    return out.decode("latin-1")


def decode_greek(code: str) -> str:
    out = bytearray()
    for j in code.encode("latin-1", errors="replace"):
        if j == 33:
            j = 225
        elif j < 42:
            j += 150
        elif j == 45:
            j = 206
        elif j < 58:
            j += 80
        elif j < 91:
            j += 73
        elif j == 95:
            j = 207
        elif j < 190:
            j += 67
        out.append(j % 256)
    return out.decode("utf-8", errors="replace")
