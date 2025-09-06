import marshal
import types
import dis

with open("SHARE.py", "rb") as f:
    data = f.read()

# যদি pyc-like ফাইল হয়
try:
    code_obj = marshal.loads(data[16:])  # pyc header 16 bytes skip
    print("=== Captured code object info ===")
    dis.dis(code_obj)

    # safe execution
    exec(code_obj, globals())
except Exception as e:
    print("Error loading code object:", e)
