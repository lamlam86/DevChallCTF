FROM ubuntu:22.04

ENV DEBIAN_FRONTEND=noninteractive

# cài socat (không cài recommend để nhẹ), dọn cache
RUN apt-get update && \
    apt-get install -y --no-install-recommends socat && \
    rm -rf /var/lib/apt/lists/*

# tạo folder và user ctf (root để set quyền rồi chuyển xuống user)
RUN mkdir -p /chall && \
    useradd -m -s /bin/bash -u 1000 ctf

WORKDIR /chall

# copy binary + flag (tạm) và set quyền hợp lý
# Lưu ý: tốt hơn là không COPY flag vào image (xem phần dưới)
COPY ret2win /chall/ret2win
COPY flag.txt /chall/flag.txt

# Chỉnh quyền: binary có thể thực thi, flag chỉ user ctf đọc
RUN chown -R root:ctf /chall && \
    chmod 750 /chall && \
    chmod 750 /chall/ret2win && \
    chmod 640 /chall/flag.txt && \
    # nếu binary cần setuid hoặc capabilities thì cân nhắc kỹ (thường không cần)
    true

# chuyển xuống user không phải root
USER ctf

EXPOSE 1337

# dùng exec form (an toàn hơn cho signal forwarding)
ENTRYPOINT ["socat", "tcp-l:1337,reuseaddr,fork", "exec:/chall/ret2win,pty,echo=0,raw,iexten=0"]